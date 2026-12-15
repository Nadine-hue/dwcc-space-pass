<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE equipment_movements DROP CHECK equipment_movements_type_chk');
        DB::statement("ALTER TABLE equipment_movements ADD CONSTRAINT equipment_movements_type_chk CHECK (type IN ('release','return','loss','never_collected'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE equipment_movements DROP CHECK equipment_movements_type_chk');
        DB::statement("ALTER TABLE equipment_movements ADD CONSTRAINT equipment_movements_type_chk CHECK (type IN ('release','return','loss'))");
    }
};
