<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Alt Text Generator API
    |--------------------------------------------------------------------------
    |
    | Defaults can be overridden in the Control Panel under
    | Addons → Alt Text Generator → Settings.
    |
    */
    'api_url' => env('ALT_TEXT_GENERATOR_API_URL', 'https://alttextgeneratorai.com/api/wp'),

    'wpkey' => env('ALT_TEXT_GENERATOR_API_KEY'),

    'language' => env('ALT_TEXT_GENERATOR_LANGUAGE', 'english'),
];
