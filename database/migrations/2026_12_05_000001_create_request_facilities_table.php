<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_facilities', function (Blueprint $table): void {
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('resource_id')->constrained('resources')->restrictOnDelete();
            $table->primary(['request_id', 'resource_id']);
            $table->index('resource_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_facilities');
    }
};
