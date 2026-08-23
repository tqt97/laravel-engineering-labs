<?php

return ['enabled' => filter_var(env('LAB_DOMAIN_DEPTH_HEALTHCARE_ENABLED', true), FILTER_VALIDATE_BOOL)];
