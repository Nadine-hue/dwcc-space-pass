<?php

namespace App\Services;

use App\Models\Request as SpaceRequest;
use Illuminate\Support\Facades\DB;

final class RequestReferenceSequenceService
{
    public function assign(SpaceRequest $request, bool $hasLinkedEquipment = false): string
    {
        $kind = match (true) {
            $request->type === 'Facility' && $hasLinkedEquipment => 'Hybrid',
            $request->type === 'Facility' => 'Facility',
            $request->type === 'Service' => 'Service',
            default => 'Equipment',
        };
        $prefix = match ($kind) {
            'Facility' => 'FACI#',
            'Hybrid' => 'FAC-EQP#',
            'Service' => 'SRV#',
            default => 'EQP#',
        };

        DB::table('request_reference_sequences')->insertOrIgnore([
            'kind' => $kind,
            'last_number' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sequence = DB::table('request_reference_sequences')
            ->where('kind', $kind)->lockForUpdate()->first();
        abort_unless($sequence && (int) $sequence->last_number < PHP_INT_MAX, 409, 'Request reference sequence is unavailable.');

        $number = (int) $sequence->last_number + 1;
        DB::table('request_reference_sequences')->where('id', $sequence->id)
            ->update(['last_number' => $number, 'updated_at' => now()]);

        return $prefix.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
