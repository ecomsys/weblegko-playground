<?php

return [
    'prose' => [
        'p1' => 'Hover Card показывает подробную информацию о ссылке или термине без клика. Это немодальная плавающая панель, которая открывается при наведении или фокусе. Задержки открытия и закрытия предотвращают мерцание, когда указатель проходит над триггером.',
    ],
    'examples' => [
        'basic-hover-card' => [
            'title' => 'Базовый hover card',
            'description' => 'Поместите Hover Card Trigger и Hover Card Content внутрь Hover Card. Наведите указатель на триггер или сфокусируйте его с помощью Tab, чтобы показать карточку. Триггер отображается как anchor, если задан href (или передан as="a"), и как button в противном случае. Невидимый мост покрывает зазор, поэтому указатель может переместиться в карточку и использовать её ссылки без закрытия.',
            'note' => 'У содержимого есть role="dialog", data-side, data-align и data-state open/closed. Выравнивание по умолчанию center; в этом примере установлено align="start", чтобы карточка оставалась внутри области превью на маленьких экранах.',
        ],
        'alignment' => [
            'title' => 'Выравнивание',
            'description' => 'Установите align в start, center (по умолчанию) или end у Hover Card Content, чтобы выбрать, по какому краю триггера следует карточка. Для левой и правой сторон align вместо этого управляет вертикальной позицией: start, center или end.',
        ],
        'opens-above-the-trigger' => [
            'title' => 'Открывается над триггером',
            'description' => 'Установите side в top, чтобы разместить карточку над триггером. Проп side также принимает bottom (по умолчанию), left и right; для left и right align управляет вертикальной позицией. Дайте контейнеру превью достаточно места над триггером, чтобы карточка не обрезалась.',
        ],
        'open-and-close-delays' => [
            'title' => 'Задержки открытия и закрытия',
            'description' => 'Задайте open-delay и close-delay в миллисекундах у Hover Card. По умолчанию 700 мс до открытия и 300 мс до закрытия. Фокус всегда открывает карточку немедленно, а Escape закрывает её немедленно.',
        ],
    ],
    'api' => [
        'x-ui::hover-card' => [
            'description' => 'отображает панель подробного превью, которая открывается при наведении или фокусе.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'open' => 'Начальное состояние открытия.',
                'openDelay' => 'Задержка в миллисекундах до открытия карточки при наведении.',
                'closeDelay' => 'Задержка в миллисекундах до закрытия карточки после того, как указатель покинул её.',
            ],
            'slots' => [
                'default' => 'Hover Card Trigger и Hover Card Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::hover-card-trigger</code> — открывает карточку при наведении или фокусе; пропы <code>href</code> и <code>as</code>. Отображает <code>&lt;a&gt;</code>, когда задан <code>href</code> или передан <code>as=&quot;a&quot;</code>, и <code>&lt;button type=&quot;button&quot;&gt;</code> в противном случае.</li>
        <li><code>x-ui::hover-card-content</code> — плавающая панель; пропы <code>side</code> (<code>bottom</code> по умолчанию, <code>top</code>, <code>left</code>, <code>right</code>) и <code>align</code> (<code>center</code> по умолчанию, <code>start</code>, <code>end</code>).</li>
      </ul>
      <p class="mt-2">Поведение: вход указателя открывает карточку после <code>openDelay</code>; выход указателя закрывает её после <code>closeDelay</code>. Фокус открывает карточку немедленно, выход фокуса из триггера и содержимого закрывает её немедленно, а Escape закрывает её немедленно. Содержимое имеет <code>role=&quot;dialog&quot;</code>, <code>data-side</code>, <code>data-align</code> и <code>data-state</code> (<code>open</code> или <code>closed</code>). Оно не телепортируется: оно абсолютно позиционируется внутри обёртки <code>relative inline-block</code>, поэтому родитель с <code>overflow: hidden</code> может его обрезать. Используйте <code>show()</code>, <code>hide()</code>, <code>showNow()</code> или <code>hideNow()</code> в выражениях Alpine для управления. Несколько карточек на одной странице сохраняют отдельное состояние.</p>',
        ],
    ],
];
