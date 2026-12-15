<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\AuditEvent;
use App\Models\SignatureVersion;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class SignatureImageService
{
    private const MAX_BYTES = 2097152;

    /** Return the current image only when its private attachment is intact. */
    public function current(User $user): ?SignatureVersion
    {
        $version = SignatureVersion::query()->where('user_id', $user->id)->where('active', true)
            ->orderByDesc('version_number')->first();

        if ($version && ! $this->validated($version)) {
            throw ValidationException::withMessages(['signature' => 'The current signature image failed its integrity check. Contact an administrator before approving.']);
        }

        return $version;
    }

    /** Historical versions may be read but are never changed when a new image is uploaded. */
    public function validated(SignatureVersion $version): ?Attachment
    {
        $attachment = $version->attachment;
        if (! $attachment || (int) $attachment->uploaded_by !== (int) $version->user_id
            || $attachment->document_version_id !== null || $attachment->disk !== 'local'
            || ! is_string($attachment->path)
            || ! preg_match('~^signature-images/'.preg_quote((string) $version->user_id, '~').'/[a-f0-9-]+\.(png|jpg)$~i', $attachment->path)
            || ! in_array($attachment->detected_mime, ['image/png', 'image/jpeg'], true)
            || (str_ends_with($attachment->path, '.png') ? 'image/png' : 'image/jpeg') !== $attachment->detected_mime
            || $attachment->byte_size < 1 || $attachment->byte_size > self::MAX_BYTES
            || ! preg_match('/^[a-f0-9]{64}$/i', (string) $attachment->sha256)
            || ! hash_equals(strtolower((string) $version->sha256), strtolower((string) $attachment->sha256))) {
            return null;
        }

        try {
            $disk = Storage::disk('local');
            if (! $disk->exists($attachment->path) || $disk->size($attachment->path) !== (int) $attachment->byte_size) return null;
            $hash = hash_file('sha256', $disk->path($attachment->path));
            return is_string($hash) && hash_equals(strtolower($attachment->sha256), strtolower($hash)) ? $attachment : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public function replace(User $user, UploadedFile $file): SignatureVersion
    {
        if (! $file->isValid() || $file->getSize() < 1 || $file->getSize() > self::MAX_BYTES) $this->invalid('Upload a PNG or JPEG image no larger than 2 MiB.');
        $realPath = $file->getRealPath();
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($realPath);
        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($mime, ['image/png', 'image/jpeg'], true)
            || ! in_array($extension, $mime === 'image/png' ? ['png'] : ['jpg', 'jpeg'], true)) {
            $this->invalid('Upload a genuine PNG or JPEG image.');
        }
        $details = @getimagesize($realPath);
        if (! $details || ($details[0] ?? 0) < 1 || ($details[1] ?? 0) < 1
            || $details[0] > 4096 || $details[1] > 4096 || $details[0] * $details[1] > 8000000
            || ($details['mime'] ?? null) !== $mime) $this->invalid('The image is invalid or too large to process.');

        // Re-encode the image so metadata and trailing data from the upload cannot be served.
        try {
            $image = $mime === 'image/png' ? @imagecreatefrompng($realPath) : @imagecreatefromjpeg($realPath);
            if (! $image) $this->invalid('The image could not be decoded.');
            ob_start();
            if ($mime === 'image/png') imagepng($image, null, 6);
            else imagejpeg($image, null, 90);
            $bytes = ob_get_clean();
            imagedestroy($image);
        } catch (\Throwable) {
            if (ob_get_level() > 0) ob_end_clean();
            $this->invalid('The image could not be processed.');
        }
        if (! is_string($bytes) || strlen($bytes) < 1 || strlen($bytes) > self::MAX_BYTES) {
            $this->invalid('The processed image must be no larger than 2 MiB.');
        }
        $storedExtension = $mime === 'image/png' ? 'png' : 'jpg';
        $path = 'signature-images/'.$user->id.'/'.Str::uuid().'.'.$storedExtension;
        if (! Storage::disk('local')->put($path, $bytes)) $this->invalid('The image could not be stored. Try again.');

        try {
            return DB::transaction(function () use ($user, $path, $bytes, $mime, $storedExtension): SignatureVersion {
                User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
                $nextNumber = (int) SignatureVersion::query()->where('user_id', $user->id)->max('version_number') + 1;
                $now = now();
                SignatureVersion::query()->where('user_id', $user->id)->where('active', true)
                    ->update(['active' => false, 'superseded_at' => $now]);
                $hash = hash('sha256', $bytes);
                $attachment = Attachment::create([
                    'document_version_id' => null, 'uploaded_by' => $user->id, 'disk' => 'local', 'path' => $path,
                    'original_name' => 'signature-'.$nextNumber.'.'.$storedExtension,
                    'detected_mime' => $mime, 'byte_size' => strlen($bytes), 'sha256' => $hash, 'created_at' => $now,
                ]);
                $version = SignatureVersion::create([
                    'user_id' => $user->id, 'attachment_id' => $attachment->id, 'version_number' => $nextNumber,
                    'sha256' => $hash, 'active' => true, 'uploaded_at' => $now,
                ]);
                AuditEvent::create([
                    'actor_id' => $user->id, 'actor_role_snapshot' => $user->role?->code,
                    'actor_department_snapshot' => $user->department?->code,
                    'action' => 'account.signature_image_uploaded', 'auditable_type' => User::class,
                    'auditable_id' => $user->id, 'outcome' => 'success',
                    'details' => ['signature_version_id' => $version->id, 'version_number' => $nextNumber, 'sha256' => $hash, 'consent' => true],
                    'correlation_id' => (string) Str::uuid(), 'occurred_at' => $now,
                ]);
                return $version;
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['signature' => $message]);
    }
}
