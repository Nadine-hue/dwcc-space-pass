<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('personnel_assignments')) {
            Schema::create('personnel_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->foreignId('role_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->dateTime('starts_at', 6);
            $table->dateTime('ends_at', 6)->nullable();
            $table->timestamps(6);
            $table->index(['department_id', 'role_id', 'active']);
            $table->index('user_id');
            });
        }

        if (! Schema::hasTable('resources')) {
            Schema::create('resources', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('office_id')->constrained()->restrictOnDelete();
            $table->string('kind', 20);
            $table->string('name');
            $table->string('code', 80)->unique();
            $table->string('category', 150)->nullable();
            $table->unsignedInteger('total_quantity')->default(1);
            $table->unsignedInteger('unavailable_quantity')->default(0);
            $table->unsignedInteger('capacity')->nullable();
            $table->boolean('active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps(6);
            $table->index(['kind', 'active']);
            });
            DB::statement("ALTER TABLE resources ADD CONSTRAINT resources_kind_chk CHECK (kind IN ('Facility','Equipment','Service')), ADD CONSTRAINT resources_quantity_chk CHECK (unavailable_quantity <= total_quantity)");
        }

        if (! Schema::hasTable('resource_unavailability')) {
            Schema::create('resource_unavailability', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('resource_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->dateTime('starts_at', 6);
            $table->dateTime('ends_at', 6);
            $table->string('reason', 500);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps(6);
            $table->index(['resource_id', 'starts_at', 'ends_at']);
            });
            DB::statement('ALTER TABLE resource_unavailability ADD CONSTRAINT resource_unavailability_interval_chk CHECK (ends_at > starts_at), ADD CONSTRAINT resource_unavailability_quantity_chk CHECK (quantity > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_unavailability');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('personnel_assignments');
    }
};
