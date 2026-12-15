<?php

namespace App\Services;

use App\Models\AccountStrike;
use App\Models\AuditEvent;
use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\User;
use App\Support\NotificationDestination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AccountStrikeService
{
    public function issue(
        User $user,
        ?SpaceRequest $request,
        string $reasonCode,
        string $reason,
        string $idempotencyKey,
        ?User $issuer = null,
    ): ?AccountStrike {
        return DB::transaction(function () use ($user, $request, $reasonCode, $reason, $idempotencyKey, $issuer) {
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $existing = AccountStrike::query()->where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return $existing;
            }

            $strikeNumber = (int) $lockedUser->strikes()->count() + 1;
            if ($strikeNumber > 3 || ! $lockedUser->active) {
                return null;
            }

            $suspended = $strikeNumber === 3;
            $strike = AccountStrike::create([
                'user_id' => $lockedUser->id,
                'request_id' => $request?->id,
                'issued_by' => $issuer?->id,
                'strike_number' => $strikeNumber,
                'reason_code' => $reasonCode,
                'reason' => $reason,
                'outcome' => $suspended ? 'Suspended' : 'Warning',
                'idempotency_key' => $idempotencyKey,
                'issued_at' => now(),
            ]);

            if ($suspended) {
                $lockedUser->forceFill([
                    'active' => false,
                    'suspended_at' => now(),
                    'suspension_reason' => 'Automatic suspension after the third reservation policy strike.',
                ])->save();
            }

            $notificationId = (string) Str::uuid();
            Notification::create([
                'id' => $notificationId,
                'type' => $suspended ? 'account_suspended' : 'account_strike',
                'notifiable_type' => User::class,
                'notifiable_id' => $lockedUser->id,
                'request_id' => $request?->id,
                'delivery_channel' => 'database',
                'delivery_status' => 'created',
                'data' => [
                    'title' => $suspended ? 'Account suspended' : 'Reservation warning',
                    'text' => $suspended
                        ? 'Your account was suspended after the third reservation policy strike.'
                        : 'A reservation policy strike was recorded. A third strike suspends the account.',
                    'reason' => $reason,
                    'strike_number' => $strikeNumber,
                    'reference' => $request?->public_reference,
                    'url' => $request ? NotificationDestination::relativeRoute('requests.show', $request) : NotificationDestination::relativeRoute('account.profile'),
                ],
            ]);

            AuditEvent::create([
                'actor_id' => $issuer?->id,
                'actor_role_snapshot' => $issuer?->role?->code ?? 'system',
                'actor_department_snapshot' => $issuer?->department?->code,
                'action' => $suspended ? 'account.suspended_by_strikes' : 'account.strike_issued',
                'auditable_type' => User::class,
                'auditable_id' => $lockedUser->id,
                'outcome' => 'success',
                'details' => ['strike_id' => $strike->id, 'strike_number' => $strikeNumber, 'request_id' => $request?->id],
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);

            return $strike;
        }, 3);
    }
}
