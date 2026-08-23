<?php

return [
    'enabled' => filter_var(env('LAB_BFF_CHO_WEB_MOBILE_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_BFF_CHO_WEB_MOBILE_MODE', 'safe'),
];
