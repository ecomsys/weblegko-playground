<?php

return [
    'prose' => [
        'p1' => 'Product Badge — метка статуса товара из категории <strong>«Дополнительные компоненты»</strong>. Она покрывает статусы New, Bestseller, Sale, Featured и Out of stock, поддерживает свои подписи, варианты и иконки и не зависит от объектов WooCommerce.',
    ],
    'examples' => [
        'statuses' => [
            'title' => 'Статусы',
            'description' => 'Каждый статус задаёт подпись, цветовой вариант и иконку по умолчанию. Установите <code>status</code> в одно из значений: <code>new</code>, <code>bestseller</code>, <code>sale</code>, <code>featured</code>, <code>out-of-stock</code>.',
            'note' => 'Цвета статусов используют токены дизайна и мягкие акцентные поверхности, которые работают в светлой и тёмной темах.',
        ],
        'sizes' => [
            'title' => 'Размеры',
            'description' => 'Доступны три размера: <code>sm</code>, <code>default</code> и <code>lg</code>.',
            'note' => 'Иконка масштабируется вместе с размером метки.',
        ],
        'custom' => [
            'title' => 'Свои подписи',
            'description' => 'Используйте <code>status=&quot;custom&quot;</code> с <code>label</code> для своего текста. Параметры <code>variant</code> и <code>icon</code> меняют цвет и иконку.',
            'note' => 'Доступные варианты: default, secondary, outline, destructive, info, warning, featured, success и muted. Иконки — имена из Lucide.',
        ],
        'override' => [
            'title' => 'Переопределение статуса',
            'description' => 'Значения по умолчанию любого статуса можно переопределить: задайте <code>label</code>, <code>variant</code> или <code>icon</code> отдельно.',
            'note' => 'Например, метка sale может показывать точный текст скидки, а featured — нейтральный primary-вариант.',
        ],
    ],
    'api' => [
        'x-ui::product-badge' => [
            'description' => 'отображает метку статуса товара с необязательной иконкой.',
            'props' => [
                'status' => 'Встроенный статус: new, bestseller, sale, featured, out-of-stock или custom.',
                'label' => 'Свой текст метки. Переопределяет подпись статуса.',
                'variant' => 'Цветовой вариант. Переопределяет вариант статуса.',
                'icon' => 'Имя иконки Lucide. Переопределяет иконку статуса; пустая строка скрывает иконку.',
                'size' => 'Размер метки: sm, default или lg.',
                'class' => 'Пользовательские Tailwind-классы, объединяемые с классами метки.',
            ],
            'events' => [],
            'slots' => [
                '—' => 'Слотов нет. Подпись задаётся параметром label.',
            ],
            'notes' => '<p>Компонент статический и не требует JavaScript. Он не читает данные товара; статус и подпись передаются явно, что сохраняет независимость от WooCommerce.</p>',
        ],
    ],
];
