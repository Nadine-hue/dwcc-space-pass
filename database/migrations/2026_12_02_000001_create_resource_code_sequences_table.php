<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resource_code_sequences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('office_id')->constrained('offices')->restrictOnDelete();
            $table->string('kind', 20);
            $table->unsignedBigInteger('last_number')->default(0);
            $table->timestamps(6);
            $table->unique(['office_id', 'kind']);
        });

        // Existing codes remain untouched. A matching prefix reserves its number
        // even if the resource's current office or kind differs from the prefix.
        foreach (DB::table('offices')->get(['id', 'code']) as $office) {
            foreach (['Facility' => 'FAC', 'Equipment' => 'EQP', 'Service' => 'SRV'] as $kind => $suffix) {
                $prefix = $office->code.'-'.$suffix.'-';
                $last = 0;
                DB::table('resources')->where('code', 'like', $prefix.'%')->orderBy('id')
                    ->select('code')->chunk(500, function ($resources) use ($prefix, &$last): void {
                        foreach ($resources as $resource) {
                            if (preg_match('/^'.preg_quote($prefix, '/').'([0-9]{4,18})$/Di', $resource->code, $matches)) {
                                $last = max($last, (int) $matches[1]);
                            }
                        }
                    });
                DB::table('resource_code_sequences')->insert([
                    'office_id' => $office->id, 'kind' => $kind, 'last_number' => $last,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        throw new RuntimeException('Resource code history must not be discarded by rollback.');
    }
};
