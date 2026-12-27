<?php

return [
    /*
     * Базовый URL документации/Playground.
     *
     * По умолчанию null — используются относительные пути через home_url(),
     * что корректно работает в локальном DDEV и при деплое (URL определяется
     * самим WordPress). Для принудительного указания публичного домена
     * задайте переменную окружения PLAYGROUND_DOCS_URL.
     */
    'docs_base_url' => env('PLAYGROUND_DOCS_URL'),

    /*
     * Единообразные относительные пути страниц.
     * Подстановка {slug} и {section} выполняется в App\Support\PlaygroundUrls.
     */
    'paths' => [
        'home' => '/',
        'components' => '/components/',
        'component' => '/components/{slug}/',
        'docs' => '/docs/{section}/',
    ],
];
