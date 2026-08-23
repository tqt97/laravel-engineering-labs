<?php

return ['enabled' => filter_var(env('LAB_DOMAIN_DEPTH_MARKETPLACE_ENABLED', true), FILTER_VALIDATE_BOOL)];
