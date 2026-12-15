<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('code', 50)->unique();
            $table->boolean('active')->default(true);
            $table->timestamps(6);
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('code', 60)->unique();
            $table->timestamps(6);
        });

        Schema::create('offices', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('code', 60)->unique();
            $table->foreignId('manager_role_id')->nullable()->constrained('roles')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps(6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offices');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('departments');
    }
};
