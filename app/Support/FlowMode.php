<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class FlowMode
{
    public static function bypassesCheckin(): bool
    {
        $value = DB::table('app_settings')
            ->where('setting_key', 'bypass_checkin')
            ->value('setting_value');

        return $value === null
            ? (bool) config('features.bypass_checkin', true)
            : filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public static function setBypassCheckin(bool $enabled): void
    {
        DB::table('app_settings')->updateOrInsert(
            ['setting_key' => 'bypass_checkin'],
            ['setting_value' => $enabled ? 'true' : 'false', 'updated_at' => now()]
        );
    }
}
