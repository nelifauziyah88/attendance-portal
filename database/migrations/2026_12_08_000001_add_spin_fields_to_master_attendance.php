<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('master_attendance', 'total_points')) {
            Schema::table('master_attendance', function (Blueprint $table) {
                $table->integer('total_points')->default(30);
            });
        }

        if (! Schema::hasColumn('master_attendance', 'whatsapp_number')) {
            Schema::table('master_attendance', function (Blueprint $table) {
                $table->string('whatsapp_number', 32)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Keep these additive participant data fields when rolling back other changes.
    }
};
