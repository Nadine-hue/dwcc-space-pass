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
            $table->string('recording_method', 20)->nullable()->after('kind');
            $table->boolean('is_set')->default(false)->after('recording_method');
            $table->string('borrow_mode', 20)->nullable()->after('is_set');
            $table->string('brand', 150)->nullable()->after('description');
            $table->string('model', 150)->nullable()->after('brand');
            $table->string('accountable_person_name', 255)->nullable()->after('model');
            $table->date('date_purchased')->nullable()->after('accountable_person_name');
            $table->date('date_deployed')->nullable()->after('date_purchased');
            $table->string('equipment_condition', 30)->nullable()->after('date_deployed');
            $table->json('technical_specifications')->nullable()->after('equipment_condition');
            $table->string('photo_path', 255)->nullable()->after('technical_specifications');
        });

        Schema::create('equipment_set_instances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('resource_id')->constrained('resources')->restrictOnDelete();
            $table->string('condition', 30)->default('Good');
            $table->boolean('active')->default(true);
            $table->timestamps(6);
            $table->index(['resource_id', 'active']);
        });

        Schema::create('equipment_set_components', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('set_instance_id')->constrained('equipment_set_instances')->restrictOnDelete();
            $table->string('component_type', 50);
            $table->string('serial_number', 150)->nullable();
            $table->string('brand', 150)->nullable();
            $table->string('model', 150)->nullable();
            $table->string('accountable_person_name', 255)->nullable();
            $table->json('technical_specifications')->nullable();
            $table->string('condition', 30)->default('Good');
            $table->boolean('active')->default(true);
            $table->timestamps(6);
            $table->index(['set_instance_id', 'active']);
        });

        Schema::create('equipment_property_codes', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 150)->unique();
            $table->foreignId('resource_id')->nullable()->constrained('resources')->restrictOnDelete();
            $table->foreignId('set_instance_id')->nullable()->constrained('equipment_set_instances')->restrictOnDelete();
            $table->foreignId('component_id')->nullable()->constrained('equipment_set_components')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps(6);
        });

        DB::statement('ALTER TABLE equipment_property_codes ADD CONSTRAINT equipment_property_codes_owner_chk CHECK (
            ((resource_id IS NOT NULL) + (set_instance_id IS NOT NULL) + (component_id IS NOT NULL)) = 1
        )');
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_property_codes');
        Schema::dropIfExists('equipment_set_components');
        Schema::dropIfExists('equipment_set_instances');
        Schema::table('resources', function (Blueprint $table) {
            $table->dropColumn([
                'recording_method',
                'is_set',
                'borrow_mode',
                'brand',
                'model',
                'accountable_person_name',
                'date_purchased',
                'date_deployed',
                'equipment_condition',
                'technical_specifications',
                'photo_path',
            ]);
        });
    }
};
