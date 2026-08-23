<?php

return ['enabled' => filter_var(env('LAB_DOMAIN_DEPTH_BLOG_ENABLED', true), FILTER_VALIDATE_BOOL)];
