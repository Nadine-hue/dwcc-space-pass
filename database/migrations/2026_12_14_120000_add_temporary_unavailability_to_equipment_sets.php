<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const CONSTRAINT = 'equipment_set_instances_temp_unavailability_pair_chk';

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            throw new RuntimeException('Equipment set temporary-unavailability checks require MySQL 8.0.16 or later.');
        }

        $version = (string) DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION);
        if (! preg_match('/^(\d+)\.(\d+)\.(\d+)/', $version, $parts)
            || version_compare("{$parts[1]}.{$parts[2]}.{$parts[3]}", '8.0.16', '<')) {
            throw new RuntimeException('Equipment set temporary-unavailability checks require MySQL 8.0.16 or later.');
        }

        Schema::table('equipment_set_instances', function (Blueprint $table): void {
            $table->string('temporary_unavailability_reason', 255)->nullable();
            $table->dateTime('temporarily_unavailable_at', 6)->nullable();
        });

        DB::statement('ALTER TABLE equipment_set_instances ADD CONSTRAINT '.self::CONSTRAINT.' CHECK (
            (temporary_unavailability_reason IS NULL AND temporarily_unavailable_at IS NULL)
            OR (temporary_unavailability_reason IS NOT NULL AND temporarily_unavailable_at IS NOT NULL)
        )');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE equipment_set_instances DROP CHECK '.self::CONSTRAINT);
        Schema::table('equipment_set_instances', function (Blueprint $table): void {
            $table->dropColumn(['temporary_unavailability_reason', 'temporarily_unavailable_at']);
        });
    }
};
