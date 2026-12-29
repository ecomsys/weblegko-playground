<?php

return [
    'prose' => [
        'p1' => 'Popover — немодальная плавающая панель, привязанная к триггеру. Она открывается по клику на триггер и закрывается при клике снаружи или по Escape. В отличие от Dialog, она не блокирует прокрутку страницы и не захватывает фокус, поэтому остальная страница остаётся доступной, пока она открыта.',
    ],
    'examples' => [
        'basic-popover' => [
            'title' => 'Базовый popover',
            'description' => 'Поместите Popover Trigger и Popover Content внутрь Popover. Содержимое размещается в относительной обёртке рядом с триггером, поэтому держите его внутри контейнера с достаточным пространством. Кликните на триггер, чтобы переключить панель, кликните снаружи или нажмите Escape, чтобы закрыть.',
            'note' => 'У триггера есть aria-haspopup="dialog" и aria-expanded; у содержимого — role="dialog", data-side, data-align и data-state open/closed. По Escape фокус возвращается к триггеру.',
        ],
        'alignment' => [
            'title' => 'Выравнивание',
            'description' => 'Установите align в start (по умолчанию), center или end у Popover Content, чтобы выбрать, по какому краю триггера следует панель. Для левой и правой сторон align вместо этого управляет вертикальной позицией: start, center или end.',
        ],
        'opens-above-the-trigger' => [
            'title' => 'Открывается над триггером',
            'description' => 'Установите side в top, чтобы разместить панель над триггером. Проп side также принимает bottom (по умолчанию), left и right; для left и right align управляет вертикальной позицией. Дайте контейнеру превью достаточно места над триггером, чтобы панель не обрезалась.',
        ],
        'disabled-trigger' => [
            'title' => 'Отключённый триггер',
            'description' => 'Установите disabled у Popover Trigger, чтобы заблокировать открытие. Триггер получает атрибут disabled и не может переключать панель.',
        ],
    ],
    'api' => [
        'x-ui::popover' => [
            'description' => 'отображает немодальную плавающую панель, привязанную к триггеру.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'open' => 'Начальное состояние открытия.',
            ],
            'slots' => [
                'default' => 'Popover Trigger и Popover Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::popover-trigger</code> — кнопка, переключающая панель; проп <code>disabled</code>; получает <code>aria-haspopup=&quot;dialog&quot;</code> и <code>aria-expanded</code>.</li>
        <li><code>x-ui::popover-content</code> — привязанная панель; пропы <code>side</code> (<code>bottom</code> по умолчанию, <code>top</code>, <code>left</code>, <code>right</code>) и <code>align</code> (<code>start</code> по умолчанию, <code>center</code>, <code>end</code>). Добавляйте классы ширины, чтобы изменить значение по умолчанию <code>w-72</code>.</li>
        <li><code>x-ui::popover-header</code>, <code>x-ui::popover-title</code>, <code>x-ui::popover-description</code> — части раскладки.</li>
      </ul>
      <p class="mt-2">Поведение: триггер вызывает <code>toggle()</code>; клик снаружи popover закрывает его; Escape закрывает и возвращает фокус к триггеру. Панель имеет <code>role=&quot;dialog&quot;</code>, <code>data-side</code>, <code>data-align</code> и <code>data-state</code> (<code>open</code> или <code>closed</code>). Содержимое не телепортируется: оно абсолютно позиционируется внутри обёртки <code>relative inline-block</code>, поэтому родитель с <code>overflow: hidden</code> может его обрезать. Используйте <code>show()</code>, <code>hide()</code> или <code>toggle()</code> в выражениях Alpine для управления. Несколько popover на одной странице сохраняют отдельное состояние.</p>',
        ],
    ],
];
