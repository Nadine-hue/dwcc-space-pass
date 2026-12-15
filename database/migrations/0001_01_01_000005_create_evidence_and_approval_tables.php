<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // This recovery branch allows an interrupted, additive migration to finish
        // without dropping the already-created evidence tables.
        if (Schema::hasTable('approval_action_documents')) {
            $hasActionDocumentUnique = DB::table('information_schema.table_constraints')
                ->where('constraint_schema', DB::getDatabaseName())
                ->where('table_name', 'approval_action_documents')
                ->where('constraint_name', 'uq_action_document')
                ->exists();

            if (! $hasActionDocumentUnique) {
                DB::statement('ALTER TABLE approval_action_documents ADD CONSTRAINT uq_action_document UNIQUE (approval_action_id, document_version_id)');
            }

            Schema::create('request_approvals', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('request_id')->constrained()->restrictOnDelete();
                $table->foreignId('approval_action_id')->constrained()->restrictOnDelete();
                $table->string('stage_key', 100);
                $table->unsignedInteger('workflow_round');
                $table->unsignedInteger('revision_number');
                $table->foreignId('role_id')->constrained()->restrictOnDelete();
                $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
                $table->string('decision', 30);
                $table->text('remarks')->nullable();
                $table->dateTime('occurred_at', 6);
                $table->unique(['request_id', 'stage_key', 'role_id', 'workflow_round'], 'uq_request_stage_role_round');
                $table->index(['request_id', 'stage_key', 'workflow_round']);
            });

            Schema::create('appeals', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('request_id')->constrained()->restrictOnDelete();
                $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
                $table->text('reason');
                $table->string('status', 40)->default('Pending');
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->foreignId('reviewing_role_id')->nullable()->constrained('roles')->restrictOnDelete();
                $table->text('resolution')->nullable();
                $table->dateTime('submitted_at', 6);
                $table->dateTime('resolved_at', 6)->nullable();
            });

            return;
        }

        Schema::create('request_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->string('kind', 50);
            $table->string('title');
            $table->string('shared_group_key', 100)->nullable();
            $table->unsignedBigInteger('current_version_id')->nullable();
            $table->timestamps(6);
            $table->unique(['request_id', 'kind']);
        });

        Schema::create('document_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained('request_documents')->restrictOnDelete();
            $table->unsignedInteger('version_number');
            $table->json('content_snapshot')->nullable();
            $table->string('storage_path', 500)->nullable();
            $table->char('content_sha256', 64);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('superseded_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->unique(['document_id', 'version_number']);
            $table->unique(['id', 'document_id']);
            $table->index('content_sha256');
        });

        Schema::table('request_documents', function (Blueprint $table): void {
            $table->foreign(['current_version_id', 'id'])
                ->references(['id', 'document_id'])
                ->on('document_versions')
                ->restrictOnDelete();
        });

        Schema::create('signature_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->unsignedInteger('version_number');
            $table->char('sha256', 64);
            $table->boolean('active')->default(true);
            $table->dateTime('uploaded_at', 6);
            $table->dateTime('superseded_at', 6)->nullable();
            $table->unique(['user_id', 'version_number']);
        });

        Schema::create('attachments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_version_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->string('disk', 50);
            $table->string('path', 500);
            $table->string('original_name');
            $table->string('detected_mime', 100);
            $table->unsignedBigInteger('byte_size');
            $table->char('sha256', 64);
            $table->dateTime('created_at', 6);
            $table->unique(['disk', 'path']);
            $table->index('document_version_id');
        });

        Schema::table('signature_versions', function (Blueprint $table): void {
            $table->foreign('attachment_id')->references('id')->on('attachments')->restrictOnDelete();
        });

        Schema::create('approval_actions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('action_type', 50);
            $table->string('stage_key', 100);
            $table->unsignedInteger('workflow_round');
            $table->unsignedInteger('revision_number');
            $table->string('consent_text_version', 100);
            $table->text('consent_snapshot');
            $table->dateTime('reauthenticated_at', 6);
            $table->dateTime('confirmed_at', 6);
            $table->string('idempotency_key', 128)->nullable();
            $table->unsignedBigInteger('request_lock_version');
            $table->string('outcome', 40);
            $table->unique(['actor_id', 'idempotency_key']);
            $table->index(['request_id', 'stage_key', 'workflow_round']);
        });

        Schema::create('approval_action_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('approval_action_id')->constrained()->restrictOnDelete();
            $table->foreignId('document_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('signature_version_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('signer_user_id')->constrained('users')->restrictOnDelete();
            $table->char('document_sha256', 64);
            $table->string('signer_name_snapshot');
            $table->string('signer_role_snapshot', 100);
            $table->dateTime('signed_at', 6);
            $table->unique(['approval_action_id', 'document_version_id'], 'uq_action_document');
        });

        Schema::create('request_approvals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('approval_action_id')->constrained()->restrictOnDelete();
            $table->string('stage_key', 100);
            $table->unsignedInteger('workflow_round');
            $table->unsignedInteger('revision_number');
            $table->foreignId('role_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 30);
            $table->text('remarks')->nullable();
            $table->dateTime('occurred_at', 6);
            $table->unique(['request_id', 'stage_key', 'role_id', 'workflow_round'], 'uq_request_stage_role_round');
            $table->index(['request_id', 'stage_key', 'workflow_round']);
        });

        Schema::create('appeals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->text('reason');
            $table->string('status', 40)->default('Pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewing_role_id')->nullable()->constrained('roles')->restrictOnDelete();
            $table->text('resolution')->nullable();
            $table->dateTime('submitted_at', 6);
            $table->dateTime('resolved_at', 6)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appeals');
        Schema::dropIfExists('request_approvals');
        Schema::dropIfExists('approval_action_documents');
        Schema::dropIfExists('approval_actions');
        Schema::table('signature_versions', function (Blueprint $table): void {
            $table->dropForeign(['attachment_id']);
        });
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('signature_versions');
        Schema::table('request_documents', function (Blueprint $table): void {
            $table->dropForeign(['current_version_id', 'id']);
        });
        Schema::dropIfExists('document_versions');
        Schema::dropIfExists('request_documents');
    }
};
