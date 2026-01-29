<?php

use TypiCMS\Modules\Services\Models\Service;
use TypiCMS\Modules\Services\Models\ServiceSection;

return [
    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    |
    | For website header, auth views, and main json-ld file.
    |
    */
    'logo' => env('APP_LOGO'),

    /*
    |--------------------------------------------------------------------------
    | Webmaster email
    |--------------------------------------------------------------------------
    |
    | For mail notifications
    |
    */
    'webmaster_email' => env('WEBMASTER_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Locales
    |--------------------------------------------------------------------------
    |
    | Available locales
    |
    */
    'locales' => [
        // 'en' => 'en_US',
        'ru' => 'ru_RU',
    ],

    /*
    |--------------------------------------------------------------------------
    | You can choose not to have main locale in URLs
    |--------------------------------------------------------------------------
    |
    | If set to false, the main locale (the first in the above array)
    | will not appears in URLs.
    |
    */
    'main_locale_in_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Max file upload size allowed
    |--------------------------------------------------------------------------
    */
    'max_file_upload_size' => env('MAX_FILE_UPLOAD_SIZE', 10000),

    /*
    |--------------------------------------------------------------------------
    | Welcome message url present in Dashboard
    |--------------------------------------------------------------------------
    */
    'welcome_message_url' => env('WELCOME_MESSAGE_URL'),

    /*
    |--------------------------------------------------------------------------
    | Folder to find template files for pages.
    | This folder is a subfolder of /resources/views/vendor/pages
    |--------------------------------------------------------------------------
    */
    'template_dir' => 'public',

    /*
    |--------------------------------------------------------------------------
    | If you use MariaDB, set this value to true
    |--------------------------------------------------------------------------
    */
    'mariadb' => false,

    /*
    |--------------------------------------------------------------------------
    | The following IP’s can visit the website without login when
    | the website is protected by a login and a password.
    |--------------------------------------------------------------------------
    */
    'authorized_ips' => [
        // '127.0.0.1',
    ],

    /*
    |--------------------------------------------------------------------------
    | Search engine configuration.
    |--------------------------------------------------------------------------
    */
    'search' => [
        'services' => [
            'model' => Service::class,
            'columns' => [
                'title',
                'summary',
            ],
        ],
        'services' => [
            'model' => ServiceSection::class,
            'columns' => [
                'title',
                'sub_title',
                'summary',
                'body',
            ],
        ]
    ],
  /*
    |--------------------------------------------------------------------------
    | Search autocmplete engine configuration.
    |--------------------------------------------------------------------------
    */
    'search_autocomplete' => [
        'services' => [
            'model' => Service::class,
            'columns' => [
                'title'
            ],
        ],
        'services' => [
            'model' => ServiceSection::class,
            'columns' => [
                'title'
            ],
        ]
    ],
    /*
    |--------------------------------------------------------------------------
    | Modules configuration.
    |--------------------------------------------------------------------------
    */
    'modules' => [
        'news' => [
            // 'per_page' => 30
        ],
    ],
];
