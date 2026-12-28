<?php

/*
 * Реестр языков Playground.
 *
 * Ключ массива languages — сегмент URL (/ru/, /en/). Чтобы добавить язык,
 * достаточно добавить запись с локалью и подписями. Значения из GET-параметров
 * здесь не используются: язык определяется только по пути URL.
 */
return [
    'default' => 'ru',

    'languages' => [
        'ru' => [
            'locale' => 'ru_RU',
            'hreflang' => 'ru',
            'og_locale' => 'ru_RU',
            'label' => 'Русский',
            'short' => 'RU',
        ],
        'en' => [
            'locale' => 'en_US',
            'hreflang' => 'en',
            'og_locale' => 'en_US',
            'label' => 'English',
            'short' => 'EN',
        ],
    ],
];
