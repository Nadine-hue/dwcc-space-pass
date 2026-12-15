<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_serial_numbers', function (Blueprint $table): void {
            $table->id();
            $table->string('serial_number', 150);
            $table->string('normalized_serial', 150);
            $table->string('manufacturer_key', 150)->default('');
            $table->foreignId('resource_serial_id')->nullable()->constrained('resource_serials')->restrictOnDelete();
            $table->foreignId('component_id')->nullable()->constrained('equipment_set_components')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps(6);
            $table->unique(['manufacturer_key', 'normalized_serial'], 'equipment_serial_numbers_identity_unique');
        });
        DB::statement('ALTER TABLE equipment_serial_numbers ADD CONSTRAINT equipment_serial_numbers_owner_chk CHECK (
            ((resource_serial_id IS NOT NULL) + (component_id IS NOT NULL)) = 1
        )');
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_serial_numbers');
    }
};
