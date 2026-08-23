<?php

return [
    'enabled' => filter_var(env('LAB_MEDIA_ENTITLEMENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_MEDIA_ENTITLEMENT_MODE', 'safe'),
];
