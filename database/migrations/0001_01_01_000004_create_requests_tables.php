<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table): void {
            $table->id();
            $table->string('public_reference', 100)->unique();
            $table->string('type', 20);
            $table->foreignId('requester_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->foreignId('facility_resource_id')->nullable()->constrained('resources')->restrictOnDelete();
            $table->foreignId('service_resource_id')->nullable()->constrained('resources')->restrictOnDelete();
            $table->foreignId('parent_request_id')->nullable()->constrained('requests')->restrictOnDelete();
            $table->string('title')->nullable();
            $table->string('classification', 30)->nullable();
            $table->text('purpose')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('starts_at', 6)->nullable();
            $table->dateTime('ends_at', 6)->nullable();
            $table->date('applied_on');
            $table->string('status', 40)->default('Draft');
            $table->string('requester_name_snapshot');
            $table->string('requester_role_snapshot', 100);
            $table->string('department_snapshot', 150);
            $table->text('rejection_reason')->nullable();
            $table->text('revision_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->unsignedBigInteger('optimistic_version')->default(0);
            $table->unsignedInteger('revision_number')->default(1);
            $table->unsignedInteger('workflow_round')->default(1);
            $table->dateTime('submitted_at', 6)->nullable();
            $table->dateTime('cancelled_at', 6)->nullable();
            $table->dateTime('expired_at', 6)->nullable();
            $table->dateTime('completed_at', 6)->nullable();
            $table->timestamps(6);
            $table->unique('parent_request_id');
            $table->index(['status', 'starts_at', 'ends_at']);
            $table->index(['requester_id', 'status']);
            $table->index('parent_request_id');
            $table->index(['parent_request_id', 'type']);
        });
        DB::statement("ALTER TABLE requests ADD CONSTRAINT requests_type_chk CHECK (type IN ('Facility','Equipment','Service')), ADD CONSTRAINT requests_interval_chk CHECK (starts_at IS NULL OR ends_at IS NULL OR ends_at > starts_at), ADD CONSTRAINT requests_parent_type_chk CHECK (parent_request_id IS NULL OR type = 'Equipment'), ADD CONSTRAINT requests_status_chk CHECK (status IN ('Draft','Submitted','Pending Approval','Approved','Returned for Revision','Rejected','Appeal Pending','Cancelled','Revoked','Expired','Completed'))");

        Schema::create('request_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('resource_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('requested_quantity');
            $table->unsignedInteger('released_quantity')->default(0);
            $table->unsignedInteger('returned_quantity')->default(0);
            $table->unsignedInteger('lost_quantity')->default(0);
            $table->string('latest_condition', 30)->nullable();
            $table->timestamps(6);
            $table->unique(['request_id', 'resource_id']);
            $table->index('resource_id');
        });
        DB::statement('ALTER TABLE request_items ADD CONSTRAINT request_items_requested_qty_chk CHECK (requested_quantity > 0), ADD CONSTRAINT request_items_released_qty_chk CHECK (released_quantity <= requested_quantity), ADD CONSTRAINT request_items_returned_qty_chk CHECK (returned_quantity + lost_quantity <= released_quantity)');
    }

    public function down(): void
    {
        Schema::dropIfExists('request_items');
        Schema::dropIfExists('requests');
    }
};
