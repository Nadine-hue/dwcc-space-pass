<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('collections')) {
            Schema::create('collections', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('office_id')->constrained()->restrictOnDelete();
                $table->string('name', 150);
                $table->text('description')->nullable();
                $table->boolean('active')->default(true);
                $table->timestamps(6);
                $table->unique(['office_id', 'name']);
            });
        }

        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('collection_id')->constrained()->restrictOnDelete();
                $table->string('name', 150);
                $table->boolean('active')->default(true);
                $table->timestamps(6);
                $table->unique(['collection_id', 'name']);
            });
        }

        if (Schema::hasTable('resources')) {
            Schema::table('resources', function (Blueprint $table): void {
                if (! Schema::hasColumn('resources', 'collection_id')) {
                    $table->foreignId('collection_id')->nullable()->after('office_id');
                }
                if (! Schema::hasColumn('resources', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->after('collection_id');
                }
                if (! Schema::hasColumn('resources', 'facility_resource_id')) {
                    $table->foreignId('facility_resource_id')->nullable()->after('category_id');
                }
                if (! Schema::hasColumn('resources', 'opening_time')) {
                    $table->time('opening_time')->nullable()->after('capacity');
                }
                if (! Schema::hasColumn('resources', 'closing_time')) {
                    $table->time('closing_time')->nullable()->after('opening_time');
                }
            });
            $this->addForeignKeyIfMissing('resources', 'collection_id', 'resources_collection_id_foreign', 'collections');
            $this->addForeignKeyIfMissing('resources', 'category_id', 'resources_category_id_foreign', 'categories');
            $this->addForeignKeyIfMissing('resources', 'facility_resource_id', 'resources_facility_resource_id_foreign', 'resources');
        }

        if (! Schema::hasTable('resource_serials')) {
            Schema::create('resource_serials', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('resource_id')->constrained()->restrictOnDelete();
                $table->string('serial_number', 150)->nullable()->unique();
                $table->text('condition_notes')->nullable();
                $table->boolean('active')->default(true);
                $table->timestamps(6);
                $table->index(['resource_id', 'active']);
            });
        }

        if (! Schema::hasTable('request_reference_sequences')) {
            Schema::create('request_reference_sequences', function (Blueprint $table): void {
                $table->id();
                $table->string('kind', 20)->unique();
                $table->unsignedBigInteger('last_number')->default(0);
                $table->timestamps(6);
            });
        }

        if (Schema::hasTable('requests')) {
            Schema::table('requests', function (Blueprint $table): void {
                if (! Schema::hasColumn('requests', 'hide_event_details')) {
                    $table->boolean('hide_event_details')->default(false);
                }
                if (! Schema::hasColumn('requests', 'workflow_status')) {
                    $table->string('workflow_status', 40)->default('Draft');
                }
                if (! Schema::hasColumn('requests', 'lifecycle_status')) {
                    $table->string('lifecycle_status', 40)->default('Not Started');
                }
                if (! Schema::hasColumn('requests', 'attendance_status')) {
                    $table->string('attendance_status', 20)->default('Pending');
                }
                if (! Schema::hasColumn('requests', 'attendance_recorded_at')) {
                    $table->dateTime('attendance_recorded_at', 6)->nullable();
                }
                if (! Schema::hasColumn('requests', 'attendance_notes')) {
                    $table->string('attendance_notes', 500)->nullable();
                }
                if (! Schema::hasColumn('requests', 'requester_action_due_at')) {
                    $table->dateTime('requester_action_due_at', 6)->nullable();
                }
            });

            if (Schema::hasColumn('requests', 'workflow_status') && Schema::hasColumn('requests', 'status')) {
                DB::statement("UPDATE requests SET workflow_status = CASE status
                    WHEN 'Draft' THEN 'Draft'
                    WHEN 'Approved' THEN 'Booked'
                    WHEN 'Completed' THEN 'Booked'
                    WHEN 'Rejected' THEN 'Rejected'
                    WHEN 'Returned for Revision' THEN 'Returned for Revision'
                    WHEN 'Cancelled' THEN 'Cancelled'
                    WHEN 'Revoked' THEN 'Revoked'
                    WHEN 'Expired' THEN 'Expired'
                    ELSE 'Pending' END
                    WHERE workflow_status = 'Draft'");
            }
            if (Schema::hasColumn('requests', 'lifecycle_status') && Schema::hasColumn('requests', 'status')) {
                DB::statement("UPDATE requests SET lifecycle_status = 'Completed/Successful' WHERE status = 'Completed'");
            }

            Schema::table('requests', function (Blueprint $table): void {
                if (! Schema::hasColumn('requests', 'service_resource_id')) {
                    $table->foreignId('service_resource_id')->nullable()->after('facility_resource_id');
                }
                if (Schema::hasColumn('requests', 'workflow_status')
                    && Schema::hasColumn('requests', 'lifecycle_status')
                    && ! $this->hasIndex('requests', 'requests_workflow_status_lifecycle_status_index')) {
                    $table->index(['workflow_status', 'lifecycle_status'], 'requests_workflow_status_lifecycle_status_index');
                }
            });
            $this->addForeignKeyIfMissing('requests', 'service_resource_id', 'requests_service_resource_id_foreign', 'resources');
        }

        if (! Schema::hasTable('approval_route_steps')) {
            Schema::create('approval_route_steps', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('request_id')->constrained()->restrictOnDelete();
                $table->unsignedInteger('workflow_round');
                $table->unsignedInteger('revision_number');
                $table->unsignedInteger('step_number');
                $table->string('stage_key', 100);
                $table->string('stage_mode', 20);
                $table->foreignId('role_id')->constrained()->restrictOnDelete();
                $table->foreignId('assigned_user_id')->nullable()->constrained('users')->restrictOnDelete();
                $table->foreignId('department_id')->nullable()->constrained()->restrictOnDelete();
                $table->foreignId('office_id')->nullable()->constrained()->restrictOnDelete();
                $table->string('status', 30)->default('Pending');
                $table->foreignId('approval_action_id')->nullable()->constrained()->restrictOnDelete();
                $table->dateTime('activated_at', 6)->nullable();
                $table->dateTime('completed_at', 6)->nullable();
                $table->dateTime('reminded_at', 6)->nullable();
                $table->timestamps(6);
                $table->unique(['request_id', 'workflow_round', 'revision_number', 'step_number', 'role_id'],
                    'uq_route_step_role');
                $table->index(['request_id', 'workflow_round', 'status']);
            });
        }

        if (! Schema::hasTable('deactivation_requests')) {
            Schema::create('deactivation_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->restrictOnDelete();
                $table->foreignId('proof_attachment_id')->nullable()->constrained('attachments')->restrictOnDelete();
                $table->text('reason');
                $table->string('status', 30)->default('Pending');
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->text('review_notes')->nullable();
                $table->dateTime('reviewed_at', 6)->nullable();
                $table->dateTime('history_sent_at', 6)->nullable();
                $table->dateTime('deactivated_at', 6)->nullable();
                $table->timestamps(6);
                $table->index(['status', 'created_at']);
                $table->index(['user_id', 'status']);
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table): void {
                if (! Schema::hasColumn('users', 'suspended_at')) {
                    $table->dateTime('suspended_at', 6)->nullable();
                }
                if (! Schema::hasColumn('users', 'suspension_reason')) {
                    $table->string('suspension_reason', 500)->nullable();
                }
            });
        }

        if (! Schema::hasTable('account_strikes')) {
            Schema::create('account_strikes', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->restrictOnDelete();
                $table->foreignId('request_id')->nullable()->constrained()->restrictOnDelete();
                $table->foreignId('issued_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->unsignedInteger('strike_number');
                $table->string('reason_code', 50);
                $table->text('reason');
                $table->string('outcome', 30);
                $table->string('idempotency_key', 128)->unique();
                $table->dateTime('issued_at', 6);
                $table->timestamps(6);
                $table->unique(['user_id', 'strike_number']);
                $table->index(['user_id', 'issued_at']);
            });
        }

        if (! Schema::hasTable('condition_logs')) {
            Schema::create('condition_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('request_id')->constrained()->restrictOnDelete();
                $table->foreignId('request_item_id')->nullable()->constrained()->restrictOnDelete();
                $table->foreignId('resource_id')->constrained()->restrictOnDelete();
                $table->foreignId('liable_user_id')->constrained('users')->restrictOnDelete();
                $table->foreignId('logged_by')->constrained('users')->restrictOnDelete();
                $table->string('phase', 20);
                $table->string('condition', 30);
                $table->text('notes')->nullable();
                $table->foreignId('resolved_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->text('resolution_notes')->nullable();
                $table->unsignedInteger('quantity')->default(1);
                $table->dateTime('logged_at', 6);
                $table->dateTime('resolved_at', 6)->nullable();
                $table->timestamps(6);
                $table->index(['request_id', 'phase']);
                $table->index(['liable_user_id', 'resolved_at']);
            });
        }

        $this->replaceCheckConstraint('resources', 'resources_facility_assignment_chk',
            "`facility_resource_id` IS NULL OR `kind` = 'Equipment'", ['facility_resource_id', 'kind']);
        $this->replaceCheckConstraint('requests', 'requests_type_chk',
            "`type` IN ('Facility','Equipment','Service')", ['type']);
        $this->replaceCheckConstraint('resources', 'resources_kind_chk',
            "`kind` IN ('Facility','Equipment','Service')", ['kind']);
        $this->addCheckConstraintIfMissing('requests', 'requests_workflow_status_chk',
            "`workflow_status` IN ('Draft','Pending','Endorsed','Approved','Booked','Rejected','Returned for Revision','Appeal Pending','Awaiting Requester Decision','Cancelled','Revoked','Expired')",
            ['workflow_status']);
        $this->addCheckConstraintIfMissing('requests', 'requests_lifecycle_status_chk',
            "`lifecycle_status` IN ('Not Started','Ongoing','Ongoing Due Process','Completed/Successful')", ['lifecycle_status']);
        $this->addCheckConstraintIfMissing('requests', 'requests_attendance_status_chk',
            "`attendance_status` IN ('Pending','Attended','Notified','No Show')", ['attendance_status']);
        $this->addCheckConstraintIfMissing('approval_route_steps', 'approval_route_steps_mode_chk',
            "`stage_mode` IN ('sequential','parallel','alternative')", ['stage_mode']);
        $this->addCheckConstraintIfMissing('approval_route_steps', 'approval_route_steps_status_chk',
            "`status` IN ('Pending','Endorsed','Approved','Rejected','Skipped')", ['status']);
        $this->addCheckConstraintIfMissing('condition_logs', 'condition_logs_phase_chk',
            "`phase` IN ('before','after')", ['phase']);
        $this->addCheckConstraintIfMissing('condition_logs', 'condition_logs_condition_chk',
            "`condition` IN ('Good','Damaged','Lost')", ['condition']);
        $this->addCheckConstraintIfMissing('deactivation_requests', 'deactivation_requests_status_chk',
            "`status` IN ('Pending','Approved','Rejected','Completed')", ['status']);
    }

    public function down(): void
    {
        foreach ([
            ['approval_route_steps', 'approval_route_steps_status_chk'],
            ['approval_route_steps', 'approval_route_steps_mode_chk'],
            ['requests', 'requests_lifecycle_status_chk'],
            ['requests', 'requests_workflow_status_chk'],
            ['requests', 'requests_attendance_status_chk'],
            ['resources', 'resources_facility_assignment_chk'],
            ['requests', 'requests_type_chk'],
            ['resources', 'resources_kind_chk'],
            ['condition_logs', 'condition_logs_phase_chk'],
            ['condition_logs', 'condition_logs_condition_chk'],
            ['deactivation_requests', 'deactivation_requests_status_chk'],
        ] as [$table, $constraint]) {
            $this->dropConstraintIfExists($table, $constraint, 'CHECK');
        }

        $this->replaceCheckConstraint('requests', 'requests_type_chk', "`type` IN ('Facility','Equipment')", ['type']);
        $this->replaceCheckConstraint('resources', 'resources_kind_chk', "`kind` IN ('Facility','Equipment')", ['kind']);

        $this->dropForeignKeyIfExists('requests', 'requests_service_resource_id_foreign');
        $this->dropForeignKeyIfExists('resources', 'resources_facility_resource_id_foreign');
        $this->dropForeignKeyIfExists('resources', 'resources_category_id_foreign');
        $this->dropForeignKeyIfExists('resources', 'resources_collection_id_foreign');

        if (Schema::hasTable('requests')) {
            $this->dropIndexIfExists('requests', 'requests_workflow_status_lifecycle_status_index');
            Schema::table('requests', function (Blueprint $table): void {
                foreach ([
                    'service_resource_id', 'hide_event_details', 'workflow_status', 'lifecycle_status',
                    'attendance_status', 'attendance_recorded_at', 'attendance_notes', 'requester_action_due_at',
                ] as $column) {
                    if (Schema::hasColumn('requests', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table): void {
                foreach (['suspended_at', 'suspension_reason'] as $column) {
                    if (Schema::hasColumn('users', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
        if (Schema::hasTable('resources')) {
            Schema::table('resources', function (Blueprint $table): void {
                foreach (['facility_resource_id', 'category_id', 'collection_id', 'opening_time', 'closing_time'] as $column) {
                    if (Schema::hasColumn('resources', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        Schema::dropIfExists('condition_logs');
        Schema::dropIfExists('account_strikes');
        Schema::dropIfExists('deactivation_requests');
        Schema::dropIfExists('approval_route_steps');
        Schema::dropIfExists('request_reference_sequences');
        Schema::dropIfExists('resource_serials');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('collections');
    }

    private function addForeignKeyIfMissing(string $table, string $column, string $constraint, string $referencedTable, string $referencedColumn = 'id'): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)
            || ! Schema::hasTable($referencedTable) || ! Schema::hasColumn($referencedTable, $referencedColumn)
            || $this->hasConstraint($table, $constraint, 'FOREIGN KEY')) {
            return;
        }

        DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$constraint}` FOREIGN KEY (`{$column}`) REFERENCES `{$referencedTable}` (`{$referencedColumn}`) ON DELETE RESTRICT");
    }

    private function addCheckConstraintIfMissing(string $table, string $constraint, string $expression, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return;
            }
        }
        if (! $this->hasConstraint($table, $constraint, 'CHECK')) {
            DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$constraint}` CHECK ({$expression})");
        }
    }

    private function replaceCheckConstraint(string $table, string $constraint, string $expression, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return;
            }
        }
        $this->dropConstraintIfExists($table, $constraint, 'CHECK');
        $this->addCheckConstraintIfMissing($table, $constraint, $expression, $columns);
    }

    private function dropForeignKeyIfExists(string $table, string $constraint): void
    {
        $this->dropConstraintIfExists($table, $constraint, 'FOREIGN KEY');
    }

    private function dropConstraintIfExists(string $table, string $constraint, string $type): void
    {
        if (! $this->hasConstraint($table, $constraint, $type)) {
            return;
        }
        $dropType = $type === 'CHECK' ? 'CHECK' : 'FOREIGN KEY';
        DB::statement("ALTER TABLE `{$table}` DROP {$dropType} `{$constraint}`");
    }

    private function hasConstraint(string $table, string $constraint, string $type): bool
    {
        if (! Schema::hasTable($table)) {
            return false;
        }

        return DB::table('information_schema.table_constraints')
            ->where('constraint_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table)
            ->where('constraint_name', $constraint)
            ->where('constraint_type', $type)
            ->exists();
    }

    private function hasIndex(string $table, string $index): bool
    {
        if (! Schema::hasTable($table)) {
            return false;
        }

        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $index)
            ->exists();
    }

    private function dropIndexIfExists(string $table, string $index): void
    {
        if ($this->hasIndex($table, $index)) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
        }
    }
};
