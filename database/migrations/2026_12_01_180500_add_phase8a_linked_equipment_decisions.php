<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requester_decision_cycles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->restrictOnDelete();
            $table->foreignId('linked_request_id')->constrained('requests')->restrictOnDelete();
            $table->string('stage_key', 100);
            $table->unsignedInteger('workflow_round');
            $table->unsignedInteger('revision_number');
            $table->string('status', 30)->default('Collecting');
            $table->unsignedBigInteger('unresolved_request_id')->storedAs("CASE WHEN status IN ('Collecting','Awaiting') THEN request_id ELSE NULL END");
            $table->dateTime('opened_at', 6);
            $table->dateTime('completed_at', 6)->nullable();
            $table->dateTime('awaiting_at', 6)->nullable();
            $table->dateTime('notified_at', 6)->nullable();
            $table->dateTime('resolved_at', 6)->nullable();
            $table->dateTime('terminated_at', 6)->nullable();
            $table->text('termination_reason')->nullable();
            $table->foreignId('terminated_by_action_id')->nullable()->constrained('approval_actions')->restrictOnDelete();
            $table->timestamps(6);
            $table->unique(['request_id', 'workflow_round', 'stage_key'], 'uq_requester_cycle_round_stage');
            $table->unique('unresolved_request_id', 'uq_requester_cycle_unresolved');
            $table->index(['request_id', 'status'], 'ix_requester_cycle_status');
            $table->index(['linked_request_id', 'workflow_round'], 'ix_requester_cycle_linked_round');
        });
        DB::statement("ALTER TABLE requester_decision_cycles ADD CONSTRAINT requester_cycle_status_chk CHECK (status IN ('Collecting','Completed','Awaiting','Resolved','Terminated')), ADD CONSTRAINT requester_cycle_times_chk CHECK ((status = 'Collecting' AND completed_at IS NULL AND awaiting_at IS NULL AND resolved_at IS NULL AND terminated_at IS NULL) OR (status = 'Completed' AND completed_at IS NOT NULL AND awaiting_at IS NULL AND resolved_at IS NULL AND terminated_at IS NULL) OR (status = 'Awaiting' AND completed_at IS NULL AND awaiting_at IS NOT NULL AND resolved_at IS NULL AND terminated_at IS NULL) OR (status = 'Resolved' AND completed_at IS NULL AND awaiting_at IS NOT NULL AND resolved_at IS NOT NULL AND terminated_at IS NULL) OR (status = 'Terminated' AND resolved_at IS NULL AND terminated_at IS NOT NULL AND CHAR_LENGTH(TRIM(termination_reason)) >= 8))");

        Schema::table('notifications', function (Blueprint $table): void {
            $table->foreignId('requester_decision_cycle_id')->nullable()->after('request_id')
                ->constrained('requester_decision_cycles')->restrictOnDelete();
            $table->unique('requester_decision_cycle_id', 'uq_notifications_requester_cycle');
        });

        Schema::create('request_item_decisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cycle_id')->constrained('requester_decision_cycles')->restrictOnDelete();
            $table->foreignId('request_id')->constrained('requests')->restrictOnDelete();
            $table->foreignId('linked_request_id')->constrained('requests')->restrictOnDelete();
            $table->foreignId('request_item_id')->constrained('request_items')->restrictOnDelete();
            $table->foreignId('approval_action_id')->constrained('approval_actions')->restrictOnDelete();
            $table->foreignId('office_id')->constrained('offices')->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->string('stage_key', 100);
            $table->unsignedInteger('workflow_round');
            $table->unsignedInteger('revision_number');
            $table->string('decision', 20);
            $table->text('reason')->nullable();
            $table->dateTime('decided_at', 6);
            $table->dateTime('created_at', 6);
            $table->unique(['cycle_id', 'request_item_id'], 'uq_item_decision_cycle_item');
            $table->unique(['approval_action_id', 'request_item_id'], 'uq_item_decision_action_item');
            $table->unique(['id', 'request_item_id', 'decision'], 'uq_item_decision_exclusion_evidence');
            $table->index(['request_item_id', 'workflow_round'], 'ix_item_decision_item_round');
            $table->index(['request_id', 'workflow_round', 'stage_key'], 'ix_item_decision_request_stage');
            $table->index(['office_id', 'decided_at'], 'ix_item_decision_office_time');
        });
        DB::statement("ALTER TABLE request_item_decisions ADD CONSTRAINT item_decision_value_chk CHECK (decision IN ('Approved','Rejected')), ADD CONSTRAINT item_decision_reason_chk CHECK ((decision = 'Approved' AND reason IS NULL) OR (decision = 'Rejected' AND reason IS NOT NULL AND CHAR_LENGTH(TRIM(reason)) >= 8))");

        Schema::table('request_items', function (Blueprint $table): void {
            $table->string('fulfillment_status', 20)->default('Active')->after('latest_condition');
            $table->dateTime('excluded_at', 6)->nullable()->after('fulfillment_status');
            $table->unsignedBigInteger('excluded_by_item_decision_id')->nullable()->after('excluded_at');
            $table->string('exclusion_decision', 20)->storedAs("CASE WHEN fulfillment_status = 'Excluded' THEN 'Rejected' ELSE NULL END")->after('excluded_by_item_decision_id');
            $table->index(['request_id', 'fulfillment_status', 'resource_id'], 'ix_request_items_fulfillment');
        });
        DB::statement("ALTER TABLE request_items ADD CONSTRAINT request_items_fulfillment_chk CHECK (fulfillment_status IN ('Active','Excluded')), ADD CONSTRAINT request_items_exclusion_chk CHECK ((fulfillment_status = 'Active' AND excluded_at IS NULL AND excluded_by_item_decision_id IS NULL) OR (fulfillment_status = 'Excluded' AND excluded_at IS NOT NULL AND excluded_by_item_decision_id IS NOT NULL)), ADD CONSTRAINT fk_request_items_exclusion_decision FOREIGN KEY (excluded_by_item_decision_id, id, exclusion_decision) REFERENCES request_item_decisions(id, request_item_id, decision) ON DELETE RESTRICT");

        Schema::create('requester_decisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cycle_id')->constrained('requester_decision_cycles')->restrictOnDelete();
            $table->foreignId('request_id')->constrained('requests')->restrictOnDelete();
            $table->foreignId('requester_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 20);
            $table->unsignedInteger('from_workflow_round');
            $table->unsignedInteger('from_revision_number');
            $table->unsignedInteger('to_workflow_round')->nullable();
            $table->unsignedInteger('to_revision_number')->nullable();
            $table->unsignedBigInteger('request_lock_version');
            $table->string('idempotency_key', 128);
            $table->string('confirmation_text_version', 100);
            $table->text('confirmation_snapshot');
            $table->dateTime('reauthenticated_at', 6);
            $table->dateTime('decided_at', 6);
            $table->dateTime('created_at', 6);
            $table->unique('cycle_id', 'uq_requester_decision_cycle');
            $table->unique(['requester_id', 'idempotency_key'], 'uq_requester_decision_idempotency');
            $table->index(['request_id', 'decided_at'], 'ix_requester_decision_request_time');
        });
        DB::statement("ALTER TABLE requester_decisions ADD CONSTRAINT requester_decision_value_chk CHECK (decision IN ('Continue','Cancel')), ADD CONSTRAINT requester_decision_target_chk CHECK ((decision = 'Continue' AND to_workflow_round IS NOT NULL AND to_revision_number IS NOT NULL) OR (decision = 'Cancel' AND to_workflow_round IS NULL AND to_revision_number IS NULL))");

        Schema::create('requester_decision_document_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('requester_decision_id');
            $table->foreignId('document_version_id');
            $table->string('document_kind', 50);
            $table->foreign('requester_decision_id', 'fk_requester_decision_docs_decision')
                ->references('id')->on('requester_decisions')->restrictOnDelete();
            $table->foreign('document_version_id', 'fk_requester_decision_docs_version')
                ->references('id')->on('document_versions')->restrictOnDelete();
            $table->unique(['requester_decision_id', 'document_version_id'], 'uq_requester_decision_document');
            $table->unique(['requester_decision_id', 'document_kind'], 'uq_requester_decision_kind');
        });
        DB::statement("ALTER TABLE requester_decision_document_versions ADD CONSTRAINT requester_decision_document_kind_chk CHECK (document_kind IN ('main','linked_equipment'))");

        DB::statement("ALTER TABLE requests DROP CHECK requests_status_chk, ADD CONSTRAINT requests_status_chk CHECK (status IN ('Draft','Submitted','Pending Approval','Awaiting Requester Decision','Approved','Returned for Revision','Rejected','Appeal Pending','Cancelled','Revoked','Expired','Completed'))");
    }

    public function down(): void
    {
        if (DB::table('requester_decision_cycles')->exists()
            || DB::table('request_item_decisions')->exists()
            || DB::table('requester_decisions')->exists()
            || DB::table('requests')->where('status', 'Awaiting Requester Decision')->exists()) {
            throw new RuntimeException('Phase 8A evidence exists; destructive rollback is prohibited.');
        }

        DB::statement("ALTER TABLE requests DROP CHECK requests_status_chk, ADD CONSTRAINT requests_status_chk CHECK (status IN ('Draft','Submitted','Pending Approval','Approved','Returned for Revision','Rejected','Appeal Pending','Cancelled','Revoked','Expired','Completed'))");
        Schema::dropIfExists('requester_decision_document_versions');
        Schema::dropIfExists('requester_decisions');
        DB::statement('ALTER TABLE request_items DROP FOREIGN KEY fk_request_items_exclusion_decision, DROP CHECK request_items_exclusion_chk, DROP CHECK request_items_fulfillment_chk');
        Schema::table('request_items', function (Blueprint $table): void {
            $table->dropIndex('ix_request_items_fulfillment');
            $table->dropColumn(['exclusion_decision', 'excluded_by_item_decision_id', 'excluded_at', 'fulfillment_status']);
        });
        Schema::dropIfExists('request_item_decisions');
        Schema::table('notifications', function (Blueprint $table): void {
            $table->dropUnique('uq_notifications_requester_cycle');
            $table->dropConstrainedForeignId('requester_decision_cycle_id');
        });
        Schema::dropIfExists('requester_decision_cycles');
    }
};
