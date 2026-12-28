<?php

return [
    'prose' => [
        'p1' => 'Dropdown Menu открывает список действий из кнопки-триггера. Поддерживает группы, метки, сочетания клавиш и destructive-элементы. Пользователи могут открыть его кликом или клавиатурой, перемещаться по элементам стрелками и закрыть по Escape или клику снаружи.',
    ],
    'examples' => [
        'basic-dropdown-menu' => [
            'title' => 'Базовый dropdown menu',
            'description' => 'Поместите Dropdown Menu Trigger и Dropdown Menu Content внутрь Dropdown Menu. Элементы вызывают hide() при клике, закрывают меню и возвращают фокус к триггеру. Отключённые элементы пропускаются при клавиатурной навигации.',
            'note' => 'У содержимого есть role="menu", data-align, data-side и минимальная ширина 8rem. Добавьте класс ширины, например <code>w-48</code>, чтобы сделать меню шире. Destructive-элементы используют <code>variant=&quot;destructive&quot;</code>.',
        ],
        'groups-icons-and-inset' => [
            'title' => 'Группы, иконки и inset',
            'description' => 'Оберните элементы в Dropdown Menu Group, чтобы держать их вместе. Используйте Dropdown Menu Label с пропом inset, когда у элементов есть иконки: метка получает тот же левый отступ, что и текст элемента. Иконки внутри элементов автоматически задают размер и цвет, включая destructive-цвет для destructive-элементов.',
        ],
        'alignment-and-side' => [
            'title' => 'Выравнивание и сторона',
            'description' => 'Установите align в start (по умолчанию) или end у Dropdown Menu Content, чтобы выровнять меню по левому или правому краю триггера. Установите side в top (по умолчанию bottom), чтобы открыть меню над триггером. Дайте контейнеру превью достаточно места над триггером, чтобы меню не обрезалось.',
        ],
    ],
    'api' => [
        'x-ui::dropdown-menu' => [
            'description' => 'отображает меню действий, открывающееся из кнопки-триггера.',
            'props' => [
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'slots' => [
                'default' => 'Dropdown Menu Trigger и Dropdown Menu Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::dropdown-menu-trigger</code> — кнопка, открывающая меню; проп <code>disabled</code>; получает <code>aria-haspopup=&quot;menu&quot;</code>, <code>aria-expanded</code> и <code>data-state</code>.</li>
        <li><code>x-ui::dropdown-menu-content</code> — панель меню; пропы <code>align</code> (<code>start</code> по умолчанию, <code>end</code>) и <code>side</code> (<code>bottom</code> по умолчанию, <code>top</code>). Имеет <code>role=&quot;menu&quot;</code>, <code>data-align</code> и <code>data-side</code>.</li>
        <li><code>x-ui::dropdown-menu-group</code> — обёртка <code>role=&quot;group&quot;</code> для связанных элементов.</li>
        <li><code>x-ui::dropdown-menu-label</code> — заголовок секции; проп <code>inset</code> добавляет левый отступ для выравнивания с текстом элемента после иконки.</li>
        <li><code>x-ui::dropdown-menu-item</code> — кнопка действия; пропы <code>variant</code> (<code>default</code>, <code>destructive</code>), <code>inset</code> и <code>disabled</code>. Имеет <code>role=&quot;menuitem&quot;</code> и <code>data-variant</code>.</li>
        <li><code>x-ui::dropdown-menu-separator</code> — линия <code>role=&quot;separator&quot;</code> между группами.</li>
        <li><code>x-ui::dropdown-menu-shortcut</code> — подсказка сочетания, выровненная по правому краю, внутри элемента.</li>
      </ul>
      <p class="mt-2">Поведение: триггер открывает меню по клику, ArrowDown или ArrowUp; при открытии с клавиатуры фокус переходит к первому элементу. Внутри меню ArrowDown и ArrowUp циклически перемещаются по включённым элементам, Home и End переходят к первому и последнему, Escape закрывает меню и возвращает фокус к триггеру, Tab закрывает его, а клик снаружи закрывает. Клик по включённому элементу закрывает меню и возвращает фокус к триггеру. Отключённые элементы пропускаются. Содержимое не телепортируется: оно абсолютно позиционируется внутри корня <code>relative inline-block</code>, поэтому родитель с <code>overflow: hidden</code> может его обрезать. У каждого меню своё состояние.</p>',
        ],
    ],
];
