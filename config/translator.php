<?php

declare(strict_types=1);

return [

    'driver' => env('TRANSLATOR_DRIVER', 'google_cloud_translate'),

    'google_cloud_translate' => [
        'project_id' => env('GOOGLE_CLOUD_TRANSLATE_PROJECT_ID', env('GOOGLE_CLOUD_PROJECT')),
        'key' => env('GOOGLE_CLOUD_TRANSLATE_API_KEY'),
        'credentials' => env('GOOGLE_CLOUD_TRANSLATE_CREDENTIALS'),
    ],

];
