<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Finish an interrupted additive run without replacing existing tables.
        if (Schema::hasTable('notifications')) {
            $hasNotificationIndex = DB::table('information_schema.statistics')
                ->where('table_schema', DB::getDatabaseName())
                ->where('table_name', 'notifications')
                ->where('index_name', 'ix_notifications_recipient')
                ->exists();

            if (! $hasNotificationIndex) {
                DB::statement('ALTER TABLE notifications ADD INDEX ix_notifications_recipient (notifiable_type, notifiable_id, read_at, created_at)');
            }

            $this->createRemainingSupportTables();

            return;
        }

        Schema::create('equipment_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('resource_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('type', 20);
            $table->unsignedInteger('quantity');
            $table->string('item_condition', 30)->nullable();
            $table->text('remarks')->nullable();
            $table->dateTime('occurred_at', 6);
            $table->string('idempotency_key', 128)->nullable();
            $table->unique(['actor_id', 'idempotency_key']);
            $table->index(['request_item_id', 'occurred_at']);
        });
        DB::statement("ALTER TABLE equipment_movements ADD CONSTRAINT equipment_movements_quantity_chk CHECK (quantity > 0), ADD CONSTRAINT equipment_movements_type_chk CHECK (type IN ('release','return','loss'))");

        Schema::create('equipment_incidents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('request_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('resource_id')->constrained()->restrictOnDelete();
            $table->foreignId('movement_id')->nullable()->constrained('equipment_movements')->restrictOnDelete();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->string('type', 20);
            $table->unsignedInteger('quantity');
            $table->text('details');
            $table->dateTime('occurred_at', 6);
        });
        DB::statement("ALTER TABLE equipment_incidents ADD CONSTRAINT equipment_incidents_type_chk CHECK (type IN ('Damaged','Lost')), ADD CONSTRAINT equipment_incidents_quantity_chk CHECK (quantity > 0)");

        Schema::create('schedule_blocks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('resource_id')->constrained()->restrictOnDelete();
            $table->string('kind', 30);
            $table->dateTime('starts_at', 6);
            $table->dateTime('ends_at', 6);
            $table->string('title');
            $table->text('reason');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps(6);
            $table->index(['resource_id', 'starts_at', 'ends_at']);
        });
        DB::statement('ALTER TABLE schedule_blocks ADD CONSTRAINT schedule_blocks_interval_chk CHECK (ends_at > starts_at)');

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->string('notifiable_type');
            $table->unsignedBigInteger('notifiable_id');
            $table->json('data');
            $table->dateTime('read_at', 6)->nullable();
            $table->foreignId('request_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('delivery_channel', 30)->default('database');
            $table->string('delivery_status', 30)->default('created');
            $table->text('delivery_error')->nullable();
            $table->timestamps(6);
            $table->index(['notifiable_type', 'notifiable_id', 'read_at', 'created_at'], 'ix_notifications_recipient');
            $table->index('request_id');
        });

        Schema::create('audit_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('actor_role_snapshot', 100)->nullable();
            $table->string('actor_department_snapshot', 150)->nullable();
            $table->string('action', 100);
            $table->string('auditable_type', 100)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('outcome', 30);
            $table->json('details')->nullable();
            $table->uuid('correlation_id')->nullable();
            $table->dateTime('occurred_at', 6);
            $table->index(['actor_id', 'occurred_at']);
            $table->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('scope', 30);
            $table->string('owner_key', 100);
            $table->string('key', 120);
            $table->json('value');
            $table->foreignId('updated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps(6);
            $table->unique(['scope', 'owner_key', 'key']);
            $table->index('user_id');
        });

        Schema::create('idempotency_keys', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('key', 128);
            $table->string('action', 100);
            $table->foreignId('request_id')->nullable()->constrained()->restrictOnDelete();
            $table->char('request_hash', 64);
            $table->json('response_snapshot')->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('expires_at', 6)->nullable();
            $table->unique(['actor_id', 'key']);
        });

        Schema::create('request_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('event_type', 80);
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40)->nullable();
            $table->json('details')->nullable();
            $table->dateTime('occurred_at', 6);
            $table->index(['request_id', 'occurred_at']);
        });
    }

    private function createRemainingSupportTables(): void
    {
        Schema::create('audit_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('actor_role_snapshot', 100)->nullable();
            $table->string('actor_department_snapshot', 150)->nullable();
            $table->string('action', 100);
            $table->string('auditable_type', 100)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('outcome', 30);
            $table->json('details')->nullable();
            $table->uuid('correlation_id')->nullable();
            $table->dateTime('occurred_at', 6);
            $table->index(['actor_id', 'occurred_at']);
            $table->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('scope', 30);
            $table->string('owner_key', 100);
            $table->string('key', 120);
            $table->json('value');
            $table->foreignId('updated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps(6);
            $table->unique(['scope', 'owner_key', 'key']);
            $table->index('user_id');
        });

        Schema::create('idempotency_keys', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('key', 128);
            $table->string('action', 100);
            $table->foreignId('request_id')->nullable()->constrained()->restrictOnDelete();
            $table->char('request_hash', 64);
            $table->json('response_snapshot')->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('expires_at', 6)->nullable();
            $table->unique(['actor_id', 'key']);
        });

        Schema::create('request_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('event_type', 80);
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40)->nullable();
            $table->json('details')->nullable();
            $table->dateTime('occurred_at', 6);
            $table->index(['request_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_events');
        Schema::dropIfExists('idempotency_keys');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('audit_events');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('schedule_blocks');
        Schema::dropIfExists('equipment_incidents');
        Schema::dropIfExists('equipment_movements');
    }
};
