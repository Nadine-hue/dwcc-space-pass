<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('offices', 'parent_office_id')) {
            Schema::table('offices', function (Blueprint $table): void {
                $table->foreignId('parent_office_id')->nullable()->after('manager_role_id');
            });
        }
        $column = DB::table('information_schema.columns')
            ->selectRaw('DATA_TYPE AS data_type, COLUMN_TYPE AS column_type, IS_NULLABLE AS is_nullable')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', 'offices')->where('column_name', 'parent_office_id')->first();
        if (! $column || $column->data_type !== 'bigint'
            || ! str_contains($column->column_type, 'unsigned') || $column->is_nullable !== 'YES') {
            throw new LogicException('The existing parent_office_id column does not match the required nullable unsigned BIGINT.');
        }

        $foreign = DB::table('information_schema.key_column_usage')
            ->selectRaw('CONSTRAINT_NAME AS constraint_name, REFERENCED_TABLE_NAME AS referenced_table_name, REFERENCED_COLUMN_NAME AS referenced_column_name')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', 'offices')->where('column_name', 'parent_office_id')
            ->whereNotNull('referenced_table_name')->first();
        if (! $foreign) {
            Schema::table('offices', function (Blueprint $table): void {
                $table->foreign('parent_office_id', 'offices_parent_office_id_foreign')
                    ->references('id')->on('offices')->restrictOnDelete();
            });
        } elseif ($foreign->constraint_name !== 'offices_parent_office_id_foreign'
            || $foreign->referenced_table_name !== 'offices' || $foreign->referenced_column_name !== 'id') {
            throw new LogicException('The existing office parent foreign key does not match the required relationship.');
        }
        $rule = DB::table('information_schema.referential_constraints')
            ->selectRaw('DELETE_RULE AS delete_rule')
            ->where('constraint_schema', DB::connection()->getDatabaseName())
            ->where('constraint_name', 'offices_parent_office_id_foreign')->first();
        if (! $rule || $rule->delete_rule !== 'RESTRICT') {
            throw new LogicException('The office parent foreign key must restrict deletion.');
        }

        $index = DB::table('information_schema.statistics')
            ->selectRaw('COLUMN_NAME AS column_name')
            ->where('table_schema', DB::connection()->getDatabaseName())
            ->where('table_name', 'offices')
            ->where('index_name', 'offices_parent_office_id_active_index')
            ->orderBy('seq_in_index')->pluck('column_name')->all();
        if ($index === []) {
            Schema::table('offices', function (Blueprint $table): void {
                $table->index(['parent_office_id', 'active']);
            });
        } elseif ($index !== ['parent_office_id', 'active']) {
            throw new LogicException('The existing office hierarchy index does not match the required columns.');
        }

        $issoId = DB::table('offices')->where('code', 'ISSO')->value('id');
        if ($issoId !== null) {
            $technicalSupport = DB::table('offices')->where('code', 'LIGHTS_SOUNDS')->first();
            if ($technicalSupport && $technicalSupport->parent_office_id !== null
                && (int) $technicalSupport->parent_office_id !== (int) $issoId) {
                throw new LogicException('Technical Support already has a different parent office.');
            }
            DB::table('offices')->where('code', 'LIGHTS_SOUNDS')->whereNull('parent_office_id')
                ->update(['parent_office_id' => $issoId]);
        }
    }

    public function down(): void
    {
        Schema::table('offices', function (Blueprint $table): void {
            $table->dropForeign(['parent_office_id']);
            $table->dropIndex(['parent_office_id', 'active']);
            $table->dropColumn('parent_office_id');
        });
    }
};
