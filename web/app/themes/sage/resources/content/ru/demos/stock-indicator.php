<?php

return [
    'prose' => [
        'p1' => 'Stock Indicator — торговый компонент из категории <strong>«Дополнительные компоненты»</strong>. Он показывает наличие товара цветной точкой и подписью. Зависимости от WooCommerce нет, компонент работает с любым источником данных о товаре.',
    ],
    'examples' => [
        'statuses' => [
            'title' => 'Статусы',
            'description' => 'Доступны пять статусов: <code>in-stock</code>, <code>low-stock</code>, <code>out-of-stock</code>, <code>preorder</code> и <code>backorder</code>. У каждого статуса свой цвет и доступная подпись.',
            'note' => 'Корневой элемент использует <code>role="status"</code> и <code>data-status</code>. Точка низкого остатка пульсирует и учитывает <code>prefers-reduced-motion</code>.',
        ],
        'quantity-auto' => [
            'title' => 'Количество и автоматический статус',
            'description' => 'Передайте <code>quantity</code>, чтобы статус определялся автоматически: ноль становится «нет в наличии», а значение не выше <code>lowThreshold</code> — низким остатком. Параметр <code>show-quantity="true"</code> добавляет число в подпись.',
            'note' => 'При явном статусе <code>low-stock</code> и количестве подпись будет «Only N left».',
        ],
        'sizes-custom' => [
            'title' => 'Размеры и свои подписи',
            'description' => 'Используйте <code>size="sm"</code>, <code>default</code> или <code>lg</code>. Параметр <code>label</code> заменяет текст, а цвет и точка остаются по статусу.',
            'note' => 'Передайте <code>label="Sold out"</code> для нужной формулировки в магазине.',
        ],
    ],
    'api' => [
        'x-ui::stock-indicator' => [
            'description' => 'показывает наличие товара цветной точкой и подписью.',
            'props' => [
                'class' => 'Пользовательские классы Tailwind, объединённые с базовыми.',
                'status' => 'Статус наличия: in-stock, low-stock, out-of-stock, preorder или backorder.',
                'quantity' => 'Необязательное количество. При статусе in-stock может автоматически дать low-stock или out-of-stock.',
                'lowThreshold' => 'Порог количества для автоматического статуса при in-stock.',
                'showQuantity' => 'Показывает количество в подписи для статусов in-stock и low-stock.',
                'label' => 'Своя подпись вместо стандартного текста статуса.',
                'size' => 'Размер: sm, default или lg.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'Слотов нет. Всё настраивается через параметры.',
            ],
            'notes' => '<p>Компонент статический и не требует JavaScript. Для интеграции с WooCommerce передавайте статус наличия и количество из данных товара.</p>',
        ],
    ],
];
