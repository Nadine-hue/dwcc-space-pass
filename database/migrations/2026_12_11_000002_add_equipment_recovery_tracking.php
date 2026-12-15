<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_incidents', function (Blueprint $table): void {
            $table->unsignedInteger('recovered_quantity')->default(0)->after('quantity');
            $table->dateTime('resolved_at', 6)->nullable()->after('occurred_at');
            $table->foreignId('resolved_by')->nullable()->after('resolved_at')->constrained('users')->restrictOnDelete();
        });

        Schema::table('equipment_movements', function (Blueprint $table): void {
            $table->foreignId('recovery_incident_id')->nullable()->constrained('equipment_incidents')->restrictOnDelete();
        });

        DB::statement('ALTER TABLE equipment_movements DROP CHECK equipment_movements_type_chk');
        DB::statement("ALTER TABLE equipment_movements ADD CONSTRAINT equipment_movements_type_chk CHECK (type IN ('release','return','loss','never_collected','recovery'))");
        DB::statement('ALTER TABLE equipment_incidents ADD CONSTRAINT equipment_incidents_recovered_quantity_chk CHECK (recovered_quantity >= 0 AND recovered_quantity <= quantity)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE equipment_incidents DROP CHECK equipment_incidents_recovered_quantity_chk');
        DB::statement('ALTER TABLE equipment_movements DROP CHECK equipment_movements_type_chk');
        DB::statement("ALTER TABLE equipment_movements ADD CONSTRAINT equipment_movements_type_chk CHECK (type IN ('release','return','loss','never_collected'))");

        Schema::table('equipment_movements', function (Blueprint $table): void {
            $table->dropForeign(['recovery_incident_id']);
            $table->dropColumn('recovery_incident_id');
        });
        Schema::table('equipment_incidents', function (Blueprint $table): void {
            $table->dropForeign(['resolved_by']);
            $table->dropColumn(['recovered_quantity', 'resolved_at', 'resolved_by']);
        });
    }
};
