<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('master_attendance', 'full_name')) {
            DB::table('master_attendance')
                ->whereNotNull('full_name')
                ->where(function ($query) {
                    $query->whereNull('name')->orWhereRaw("TRIM(name) = ''");
                })
                ->update(['name' => DB::raw('full_name')]);

            Schema::table('master_attendance', function (Blueprint $table) {
                $table->dropColumn('full_name');
            });
        }

        if (! Schema::hasTable('app_settings')) {
            Schema::create('app_settings', function (Blueprint $table) {
                $table->string('setting_key', 100)->primary();
                $table->text('setting_value');
                $table->timestamps();
            });
        }

        DB::table('app_settings')->updateOrInsert(
            ['setting_key' => 'bypass_checkin'],
            ['setting_value' => config('features.bypass_checkin', true) ? 'true' : 'false']
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
