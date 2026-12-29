<?php

return [
    'prose' => [
        'p1' => 'Badge — компактная метка для статусов, счётчиков, категорий и тегов. По умолчанию он отображает <code>span</code>, а при передаче <code>href</code> — <code>a</code>, поэтому Badge может быть и небольшой ссылкой.',
    ],
    'examples' => [
        'variants' => [
            'title' => 'Варианты',
            'description' => 'Шесть вариантов: default, secondary, destructive, outline, ghost и link. Используйте destructive для ошибок и предупреждений, secondary для нейтральных меток, outline для фильтров.',
        ],
        'with-icons-and-status-dots' => [
            'title' => 'С иконками и точками статуса',
            'description' => 'Добавьте иконку до или после текста или небольшую цветную точку для живого статуса. Используйте data-icon, чтобы получить компактные отступы с этой стороны.',
            'note' => 'Badge задаёт размер <code>0.75rem</code> каждому прямому дочернему SVG. Добавьте класс вроде <code>size-2</code> к span-точке, чтобы она оставалась маленькой.',
        ],
        'badges-as-links' => [
            'title' => 'Badge как ссылки',
            'description' => 'Передайте href (или as="a"), чтобы отрендерить ссылку со стилями Badge. Тогда при наведении ссылка подчёркивается или меняет фон.',
            'note' => 'В Weblegko UI нет <code>asChild</code>. Используйте <code>href</code> или <code>as=&quot;a&quot;</code> для Badge-ссылки. Для внешних ссылок добавляйте <code>target=&quot;_blank&quot;</code> и <code>rel=&quot;noopener noreferrer&quot;</code>.',
        ],
        'in-cards-and-headings' => [
            'title' => 'В карточках и заголовках',
            'description' => 'Badge хорошо смотрится рядом с заголовком, в списке элементов или как счётчик на кнопках. Он не растягивается: Badge сохраняет ширину содержимого.',
        ],
        'custom-size-and-style' => [
            'title' => 'Свой размер и стиль',
            'description' => 'По умолчанию Badge маленький и компактный. Переопределяйте высоту, отступы и размер текста Tailwind-классами, когда Badge — главный статус блока.',
        ],
    ],
    'api' => [
        'x-ui::badge' => [
            'description' => 'отображает span или ссылку, если задан href.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'variant' => 'Визуальный вариант: default, secondary, destructive, outline, ghost, link.',
                'href' => 'Цель ссылки. Отображает элемент anchor.',
                'as' => 'Принудительно задать корневой элемент: a отображает ссылку.',
            ],
            'slots' => [
                'default' => 'Текст Badge, иконка или точка статуса.',
            ],
            'notes' => 'Остальные атрибуты (<code>class</code>, <code>target</code>, <code>rel</code>, <code>aria-*</code>, <code>data-*</code>) передаются корневому элементу. У Badge нет JavaScript и событий. <code>asChild</code> нет: для ссылок используйте <code>href</code> или <code>as=&quot;a&quot;</code>.',
        ],
    ],
];
