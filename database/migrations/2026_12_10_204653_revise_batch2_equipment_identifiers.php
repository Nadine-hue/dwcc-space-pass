<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->string('code', 150)->nullable()->change();
        });

        Schema::table('resource_serials', function (Blueprint $table): void {
            $table->string('manufacturer_name', 150)->nullable()->after('serial_number');
            $table->string('normalized_serial', 150)->nullable()->after('manufacturer_name');
        });
        DB::statement('ALTER TABLE resource_serials DROP INDEX resource_serials_serial_number_unique');
        DB::statement('ALTER TABLE resource_serials ADD UNIQUE resource_serials_manufacturer_normalized_serial_unique (manufacturer_name, normalized_serial)');

        Schema::table('equipment_set_components', function (Blueprint $table): void {
            $table->string('manufacturer_name', 150)->nullable()->after('serial_number');
            $table->string('normalized_serial', 150)->nullable()->after('manufacturer_name');
        });
        DB::statement('ALTER TABLE equipment_set_components ADD UNIQUE equipment_set_components_manufacturer_normalized_serial_unique (manufacturer_name, normalized_serial)');
        DB::statement('ALTER TABLE equipment_set_components ADD COLUMN property_code VARCHAR(150) NULL AFTER model');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE equipment_set_components DROP INDEX equipment_set_components_manufacturer_normalized_serial_unique');
        Schema::table('equipment_set_components', function (Blueprint $table): void {
            $table->dropColumn(['manufacturer_name', 'normalized_serial', 'property_code']);
        });
        DB::statement('ALTER TABLE resource_serials DROP INDEX resource_serials_manufacturer_normalized_serial_unique');
        Schema::table('resource_serials', function (Blueprint $table): void {
            $table->dropColumn(['manufacturer_name', 'normalized_serial']);
        });
        DB::statement('ALTER TABLE resource_serials ADD UNIQUE resource_serials_serial_number_unique (serial_number)');
        Schema::table('resources', function (Blueprint $table): void {
            $table->string('code', 80)->nullable(false)->change();
        });
    }
};
