<?php

return [
    'prose' => [
        'p1' => 'Cookie Consent запрашивает разрешение посетителя перед сохранением необязательных cookies. Поддерживает обязательные и необязательные категории, диалог настроек, сохранение согласия и события для приложения. Компонент не загружает сторонние скрипты самостоятельно.',
    ],
    'examples' => [
        'sandbox' => [
            'title' => 'Интерактивная песочница',
            'description' => 'Используйте кнопки управления для сброса, показа, принятия, отклонения и повторного открытия настроек. Панель показывает текущее и сохранённое состояние согласия.',
            'note' => 'Сброс очищает сохранённое согласие в localStorage и снова показывает баннер. Компонент предоставляет методы reset(), show(), openPreferences(), accept() и reject() для интеграции.',
        ],
        'first-visit' => [
            'title' => 'Первый визит',
            'description' => 'При первом визите показывается баннер, а необязательные категории отключены до согласия.',
            'note' => 'Обязательные категории всегда включены и не могут быть отключены.',
        ],
        'custom-texts' => [
            'title' => 'Пользовательские тексты',
            'description' => 'Переопределение заголовков, описаний и подписей кнопок.',
            'note' => 'Все видимые строки можно локализовать через props.',
        ],
    ],
    'api' => [
        'x-ui::cookie-consent' => [
            'description' => 'баннер согласия на cookies с категориями и диалогом настроек.',
            'props' => [
                'title' => 'Заголовок баннера. По умолчанию: We use cookies.',
                'description' => 'Описание баннера. По умолчанию: We use cookies to improve your experience and analyze traffic.',
                'acceptLabel' => 'Подпись кнопки принятия. По умолчанию: Accept all.',
                'rejectLabel' => 'Подпись кнопки отклонения. По умолчанию: Reject all.',
                'preferencesLabel' => 'Подпись кнопки настроек. По умолчанию: Preferences.',
                'storageKey' => 'Ключ localStorage для согласия. По умолчанию: weblegko-cookie-consent.',
                'expires' => 'Срок жизни согласия в днях. По умолчанию: 365.',
                'showPreferences' => 'Показывать кнопку и диалог настроек. По умолчанию: true.',
                'position' => 'Позиция баннера: bottom, top или center. По умолчанию: bottom.',
                'categories' => 'Массив категорий с key, label, description, required и default. По умолчанию: [].',
                'saveLabel' => 'Подпись кнопки сохранения. По умолчанию: Save preferences.',
                'acceptAllLabel' => 'Подпись кнопки «Принять все» в диалоге. По умолчанию: Accept all.',
                'rejectAllLabel' => 'Подпись кнопки «Отклонить все» в диалоге. По умолчанию: Reject all.',
                'preferencesTitle' => 'Заголовок диалога. По умолчанию: Cookie preferences.',
                'preferencesDescription' => 'Описание диалога. По умолчанию: Choose which cookies you allow.',
                'class' => 'Дополнительные классы для контейнера баннера.',
            ],
            'events' => [
                'ui-cookie-consent' => 'Отправляется после сохранения согласия. Полезная нагрузка: { consent }.',
                'ui-cookie-consent-reset' => 'Отправляется после reset().',
            ],
            'slots' => [
                ['—'],
            ],
            'notes' => '<p>Корневой элемент имеет <code>data-slot="cookie-consent"</code> и использует <code>x-data="uiCookieConsent(...)"</code>. Согласие хранится в localStorage под storageKey и истекает через указанное количество дней. Обязательные категории всегда включены.</p>
      <p class="mt-2">Диалог настроек имеет <code>role="dialog"</code> и <code>aria-modal="true"</code>. Клик по фону или нажатие Escape закрывают его. При открытии фокус переходит к первому элементу управления.</p>
      <p class="mt-2">Публичные методы: <code>accept()</code>, <code>reject()</code>, <code>show()</code>, <code>openPreferences()</code>, <code>close()</code>, <code>acceptAll()</code>, <code>rejectAll()</code>, <code>save()</code> и <code>reset()</code>. Используйте их через Alpine: <code>Alpine.$data(root)</code>.</p>',
        ],
    ],
];
