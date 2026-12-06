<?php

return [
    'max_mb' => (int) env('UPLOAD_MAX_MB', 500),
    'quota_mb' => (int) env('STORAGE_QUOTA_MB', 5120),
];
