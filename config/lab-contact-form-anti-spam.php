<?php

return [
    'enabled' => filter_var(env('LAB_CONTACT_FORM_ANTI_SPAM_ENABLED', true), FILTER_VALIDATE_BOOL),
    'demo_mode' => env('LAB_CONTACT_FORM_ANTI_SPAM_MODE', 'safe'),
];
