<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('event_control')) {
            return;
        }

        Schema::create('event_control', function (Blueprint $table) {
            $table->id();
            $table->timestamp('event_start')->nullable();
            $table->timestamp('event_end')->nullable();
        });
    }

    public function down(): void
    {
        // Keep the table and configured schedule when rolling back this migration.
    }
};
