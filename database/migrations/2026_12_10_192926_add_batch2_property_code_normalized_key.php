<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_property_codes', function (Blueprint $table) {
            $table->string('normalized_code', 150)->nullable()->after('code');
        });
        DB::table('equipment_property_codes')->orderBy('id')->get(['id', 'code'])->each(function (object $row): void {
            DB::table('equipment_property_codes')->where('id', $row->id)->update([
                'normalized_code' => mb_strtolower(trim((string) $row->code)),
            ]);
        });
        DB::statement('ALTER TABLE equipment_property_codes MODIFY normalized_code VARCHAR(150) NOT NULL');
        DB::statement('ALTER TABLE equipment_property_codes ADD UNIQUE equipment_property_codes_normalized_code_unique (normalized_code)');
    }

    public function down(): void
    {
        Schema::table('equipment_property_codes', function (Blueprint $table) {
            $table->dropUnique('equipment_property_codes_normalized_code_unique');
            $table->dropColumn('normalized_code');
        });
    }
};
