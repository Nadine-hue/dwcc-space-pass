<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $serviceResources = DB::table('resources')->where('kind', 'Service')->count();
        $serviceRequests = DB::table('requests')->where('type', 'Service')->count();
        $serviceLinks = DB::table('requests')->whereNotNull('service_resource_id')->count();
        $serviceItems = DB::table('request_items')
            ->join('resources', 'resources.id', '=', 'request_items.resource_id')
            ->where('resources.kind', 'Service')
            ->count();
        $serviceUnavailability = DB::table('resource_unavailability')
            ->join('resources', 'resources.id', '=', 'resource_unavailability.resource_id')
            ->where('resources.kind', 'Service')
            ->count();
        $serviceSchedules = DB::table('schedule_blocks')
            ->join('resources', 'resources.id', '=', 'schedule_blocks.resource_id')
            ->where('resources.kind', 'Service')
            ->count();

        if ($serviceResources + $serviceRequests + $serviceLinks + $serviceItems + $serviceUnavailability + $serviceSchedules > 0) {
            throw new RuntimeException('Phase 4.1 cannot remove Service support while affected records or dependencies exist.');
        }

        DB::statement('ALTER TABLE resources DROP CHECK resources_kind_chk');
        DB::statement("ALTER TABLE resources ADD CONSTRAINT resources_kind_chk CHECK (kind IN ('Facility','Equipment'))");

        DB::statement('ALTER TABLE requests DROP CHECK requests_type_chk');
        DB::statement('ALTER TABLE requests DROP FOREIGN KEY requests_service_resource_id_foreign');
        DB::statement('ALTER TABLE requests DROP COLUMN service_resource_id');
        DB::statement("ALTER TABLE requests ADD CONSTRAINT requests_type_chk CHECK (type IN ('Facility','Equipment'))");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE resources DROP CHECK resources_kind_chk");
        DB::statement("ALTER TABLE resources ADD CONSTRAINT resources_kind_chk CHECK (kind IN ('Facility','Equipment','Service'))");

        DB::statement('ALTER TABLE requests DROP CHECK requests_type_chk');
        DB::statement('ALTER TABLE requests ADD COLUMN service_resource_id BIGINT UNSIGNED NULL AFTER facility_resource_id');
        DB::statement('ALTER TABLE requests ADD CONSTRAINT requests_service_resource_id_foreign FOREIGN KEY (service_resource_id) REFERENCES resources (id) ON DELETE RESTRICT');
        DB::statement("ALTER TABLE requests ADD CONSTRAINT requests_type_chk CHECK (type IN ('Facility','Equipment','Service'))");
    }
};
