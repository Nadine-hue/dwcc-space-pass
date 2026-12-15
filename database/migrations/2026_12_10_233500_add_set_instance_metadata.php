<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_set_instances', function (Blueprint $table): void {
            $table->string('set_name', 150)->nullable()->after('resource_id');
            $table->string('serial_number', 150)->nullable()->after('set_name');
            $table->string('manufacturer_name', 150)->nullable()->after('serial_number');
            $table->string('normalized_serial', 150)->nullable()->after('manufacturer_name');
            $table->string('brand', 150)->nullable()->after('normalized_serial');
            $table->string('model', 150)->nullable()->after('brand');
            $table->string('accountable_person_name', 255)->nullable()->after('model');
            $table->date('date_purchased')->nullable()->after('accountable_person_name');
            $table->date('date_deployed')->nullable()->after('date_purchased');
            $table->json('technical_specifications')->nullable()->after('date_deployed');
            $table->string('photo_path', 255)->nullable()->after('technical_specifications');
        });

        Schema::table('equipment_set_components', function (Blueprint $table): void {
            $table->date('date_purchased')->nullable()->after('accountable_person_name');
            $table->date('date_deployed')->nullable()->after('date_purchased');
            $table->string('photo_path', 255)->nullable()->after('technical_specifications');
        });

        Schema::table('equipment_serial_numbers', function (Blueprint $table): void {
            $table->foreignId('set_instance_id')->nullable()->after('resource_serial_id')
                ->constrained('equipment_set_instances')->restrictOnDelete();
        });
        DB::statement('ALTER TABLE equipment_serial_numbers DROP CONSTRAINT equipment_serial_numbers_owner_chk');
        DB::statement('ALTER TABLE equipment_serial_numbers ADD CONSTRAINT equipment_serial_numbers_owner_chk CHECK (((resource_serial_id IS NOT NULL) + (set_instance_id IS NOT NULL) + (component_id IS NOT NULL)) = 1)');
        DB::statement('ALTER TABLE equipment_set_instances ADD INDEX equipment_set_instances_serial_lookup (manufacturer_name, normalized_serial)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE equipment_serial_numbers DROP CONSTRAINT equipment_serial_numbers_owner_chk');
        DB::statement('ALTER TABLE equipment_serial_numbers ADD CONSTRAINT equipment_serial_numbers_owner_chk CHECK (((resource_serial_id IS NOT NULL) + (component_id IS NOT NULL)) = 1)');
        Schema::table('equipment_serial_numbers', function (Blueprint $table): void {
            $table->dropForeign(['set_instance_id']);
            $table->dropColumn('set_instance_id');
        });
        Schema::table('equipment_set_components', function (Blueprint $table): void {
            $table->dropColumn(['date_purchased', 'date_deployed', 'photo_path']);
        });
        Schema::table('equipment_set_instances', function (Blueprint $table): void {
            $table->dropIndex('equipment_set_instances_serial_lookup');
            $table->dropColumn([
                'set_name', 'serial_number', 'manufacturer_name', 'normalized_serial', 'brand', 'model',
                'accountable_person_name', 'date_purchased', 'date_deployed', 'technical_specifications', 'photo_path',
            ]);
        });
    }
};
