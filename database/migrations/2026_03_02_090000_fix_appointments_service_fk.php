<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE services ENGINE=InnoDB');
        DB::statement('ALTER TABLE appointments ENGINE=InnoDB');

        $servicesId = DB::selectOne("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'services' AND COLUMN_NAME = 'id'");
        if (!$servicesId || stripos($servicesId->COLUMN_TYPE, 'bigint') === false) {
            DB::statement('ALTER TABLE services MODIFY COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }

        if (Schema::hasColumn('appointments', 'service_id')) {
            $apptService = DB::selectOne("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'appointments' AND COLUMN_NAME = 'service_id'");
            if (!$apptService || stripos($apptService->COLUMN_TYPE, 'bigint') === false) {
                DB::statement('ALTER TABLE appointments MODIFY COLUMN service_id BIGINT UNSIGNED NULL');
            } else {
                DB::statement('ALTER TABLE appointments MODIFY COLUMN service_id BIGINT UNSIGNED NULL');
            }
        } else {
            Schema::table('appointments', function (Blueprint $table) {
                $table->unsignedBigInteger('service_id')->nullable()->after('email');
            });
        }

        DB::statement('UPDATE appointments a LEFT JOIN services s ON a.service_id = s.id SET a.service_id = NULL WHERE a.service_id IS NOT NULL AND s.id IS NULL');

        $fk = DB::selectOne("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'appointments' AND COLUMN_NAME = 'service_id' AND REFERENCED_TABLE_NAME IS NOT NULL");
        if ($fk && isset($fk->CONSTRAINT_NAME)) {
            DB::statement('ALTER TABLE appointments DROP FOREIGN KEY ' . $fk->CONSTRAINT_NAME);
        }

        Schema::table('appointments', function (Blueprint $table) {
            $table->foreign('service_id')->references('id')->on('services')->nullOnDelete();
        });
    }

    public function down(): void
    {
        $fk = DB::selectOne("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'appointments' AND COLUMN_NAME = 'service_id' AND REFERENCED_TABLE_NAME = 'services'");
        if ($fk && isset($fk->CONSTRAINT_NAME)) {
            DB::statement('ALTER TABLE appointments DROP FOREIGN KEY ' . $fk->CONSTRAINT_NAME);
        }
    }
};
