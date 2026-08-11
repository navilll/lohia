<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `migrations` MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT;');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `migrations` MODIFY COLUMN `id` INT UNSIGNED NOT NULL;');
        }
    }
};
