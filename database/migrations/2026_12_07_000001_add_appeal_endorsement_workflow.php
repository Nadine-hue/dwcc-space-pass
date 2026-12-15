<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appeals', function (Blueprint $table): void {
            $table->json('endorsement_route')->nullable()->after('reviewing_role_id');
        });

        Schema::create('appeal_endorsements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('appeal_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('stage_number');
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('role_code', 50);
            $table->text('notes');
            $table->dateTime('endorsed_at', 6);
            $table->unique(['appeal_id', 'stage_number']);
            $table->index(['appeal_id', 'role_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appeal_endorsements');
        Schema::table('appeals', function (Blueprint $table): void {
            $table->dropColumn('endorsement_route');
        });
    }
};
