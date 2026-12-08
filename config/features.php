<?php

return [
    // Initial fallback only. Runtime mode is persisted in app_settings and toggled in the UI.
    'bypass_checkin' => (bool) env('BYPASS_CHECKIN', true),
];
