<?php

return [
    'prose' => [
        'p1' => 'Context Menu открывается в точке указателя при правом клике. Он заменяет контекстное меню браузера внутри области триггера. Меню использует те же элементы, метки, сочетания клавиш и клавиатурное поведение, что и Dropdown Menu.',
    ],
    'examples' => [
        'basic-context-menu' => [
            'title' => 'Базовый context menu',
            'description' => 'Поместите Context Menu Trigger и Context Menu Content внутрь Context Menu. Правый клик внутри пунктирной области открывает меню в точке указателя. Позиция ограничивается, чтобы оставаться внутри viewport. Клик по элементу, Escape или клик снаружи закрывают его.',
            'note' => 'Триггер — обычный контейнер с <code>tabindex=&quot;-1&quot;</code> и <code>data-slot=&quot;context-menu-trigger&quot;</code>. Передавайте классы размера и границы, чтобы сделать область правого клика видимой. Содержимое имеет <code>role=&quot;menu&quot;</code> и фиксируется по координатам указателя.',
        ],
        'labels-shortcuts-and-variants' => [
            'title' => 'Метки, сочетания и варианты',
            'description' => 'Добавьте Context Menu Label, подсказки сочетаний и destructive-стилизацию, чтобы собрать полноценное меню. Сочетания выровнены по правому краю и меняют цвет, когда их элемент сфокусирован. Добавьте класс ширины вроде w-52, чтобы задать ширину меню.',
        ],
    ],
    'api' => [
        'x-ui::context-menu' => [
            'description' => 'отображает меню, которое открывается в точке указателя при правом клике.',
            'props' => [
                'class' => 'Объединяется с корневыми классами (корень использует display: contents).',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'slots' => [
                'default' => 'Context Menu Trigger и Context Menu Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::context-menu-trigger</code> — область, открывающая меню по событию <code>contextmenu</code>; оборачивает любое содержимое. Это <code>div</code> с <code>tabindex=&quot;-1&quot;</code> и <code>select-none</code>; добавляйте классы размера, границы и выравнивания, чтобы определить область клика.</li>
        <li><code>x-ui::context-menu-content</code> — фиксированная панель, позиционируемая по указателю; ограничивается, чтобы оставаться минимум в 8 px внутри viewport. Имеет <code>role=&quot;menu&quot;</code>, <code>min-width</code> 9rem и <code>max-height</code> 24rem. Добавляйте класс ширины вроде <code>w-52</code>.</li>
        <li><code>x-ui::context-menu-item</code> — кнопка действия; пропы <code>variant</code> (<code>default</code>, <code>destructive</code>), <code>inset</code> и <code>disabled</code>. Имеет <code>role=&quot;menuitem&quot;</code> и <code>data-variant</code>.</li>
        <li><code>x-ui::context-menu-label</code> — заголовок секции; проп <code>inset</code> добавляет левый отступ для выравнивания с текстом элемента после иконки.</li>
        <li><code>x-ui::context-menu-separator</code> — линия <code>role=&quot;separator&quot;</code> между группами.</li>
        <li><code>x-ui::context-menu-shortcut</code> — подсказка сочетания, выровненная по правому краю, внутри элемента; её цвет следует за сфокусированным элементом.</li>
      </ul>
      <p class="mt-2">Поведение: правый клик внутри триггера предотвращает меню браузера и открывает меню в точке указателя; фокус переходит к первому включённому элементу. ArrowDown и ArrowUp циклически перемещаются по включённым элементам, Home и End переходят к первому и последнему, Escape закрывает меню и возвращает фокус к триггеру, Tab закрывает его, а клик снаружи закрывает. Клик по включённому элементу закрывает меню и возвращает фокус к триггеру. Отключённые элементы пропускаются. Подкомпонента Context Menu Group нет: используйте метки и разделители для организации элементов. У каждого меню своё состояние.</p>',
        ],
    ],
];
