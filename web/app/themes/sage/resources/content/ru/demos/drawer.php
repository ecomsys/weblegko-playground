<?php

return [
    'prose' => [
        'p1' => 'Drawer — модальная панель, выезжающая с края экрана. Ведёт себя как dialog (телепортированное содержимое, overlay, блокировка прокрутки, захват фокуса, закрытие по Escape и backdrop) и добавляет ручку перетаскивания для закрытия касанием и мышью.',
    ],
    'examples' => [
        'basic-drawer' => [
            'title' => 'Базовый drawer',
            'description' => 'Поместите Drawer Trigger и Drawer Content внутрь Drawer. Направление по умолчанию bottom, поэтому панель выезжает снизу вверх. При открытии фокус переходит в панель; Escape, клик по overlay и кнопка закрытия закрывают её; фокус возвращается к триггеру.',
            'note' => 'У триггера есть aria-haspopup="dialog" и aria-expanded; у панели — role="dialog", aria-modal="true", data-vaul-drawer-direction и data-state. Ручка отображается по умолчанию и поддерживает перетаскивание указателем.',
        ],
        'all-four-directions' => [
            'title' => 'Все четыре направления',
            'description' => 'Установите direction в top, right, bottom или left у Drawer Content. Левый и правый drawer заполняют высоту; верхний и нижний — ширину. У каждого drawer своё состояние, и их можно открывать независимо.',
        ],
        'drawer-without-handle' => [
            'title' => 'Drawer без ручки',
            'description' => 'Установите handle в false у Drawer Content, чтобы скрыть ручку перетаскивания. Drawer по-прежнему закрывается по Escape, клику по backdrop и кнопке закрытия; используйте это для форм, где перетаскивание не должно закрывать его.',
        ],
    ],
    'api' => [
        'x-ui::drawer' => [
            'description' => 'отображает модальный drawer, выезжающий с края экрана.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'open' => 'Начальное состояние открытия.',
            ],
            'slots' => [
                'default' => 'Drawer Trigger и Drawer Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::drawer-trigger</code> — открывает drawer; проп <code>disabled</code>; атрибут <code>aria-expanded</code> привязан к состоянию.</li>
        <li><code>x-ui::drawer-content</code> — телепортированная панель; пропы <code>direction</code> (<code>bottom</code> по умолчанию, <code>top</code>, <code>left</code>, <code>right</code>) и <code>handle</code> (по умолчанию true).</li>
        <li><code>x-ui::drawer-header</code>, <code>x-ui::drawer-title</code>, <code>x-ui::drawer-description</code>, <code>x-ui::drawer-footer</code> — части раскладки.</li>
        <li><code>x-ui::drawer-close</code> — кнопка, закрывающая drawer.</li>
      </ul>
      <p class="mt-2">Поведение совпадает с Dialog: блокировка прокрутки body, переход фокуса к первому фокусируемому элементу, захват Tab, закрытие по Escape и backdrop, восстановление фокуса к триггеру. Ручка поддерживает перетаскивание указателем для закрытия, когда пройденное расстояние превышает порог. Используйте <code>hide()</code> в выражениях Alpine, чтобы закрыть из собственного кода. Верхний и нижний drawer заполняют ширину; левый и правый заполняют высоту и имеют <code>w-3/4</code> до <code>sm:max-w-sm</code>.</p>',
        ],
    ],
];
