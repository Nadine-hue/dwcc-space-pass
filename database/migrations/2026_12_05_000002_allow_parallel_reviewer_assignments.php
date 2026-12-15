<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approval_route_steps', function (Blueprint $table): void {
            $table->dropUnique('uq_route_step_role');
            $table->unique(
                ['request_id', 'workflow_round', 'revision_number', 'step_number', 'role_id', 'office_id'],
                'uq_route_step_reviewer',
            );
        });
    }

    public function down(): void
    {
        Schema::table('approval_route_steps', function (Blueprint $table): void {
            $table->dropUnique('uq_route_step_reviewer');
            $table->unique(
                ['request_id', 'workflow_round', 'revision_number', 'step_number', 'role_id'],
                'uq_route_step_role',
            );
        });
    }
};
