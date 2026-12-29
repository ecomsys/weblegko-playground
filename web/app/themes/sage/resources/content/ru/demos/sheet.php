<?php

return [
    'prose' => [
        'p1' => 'Sheet — модальная панель, прикреплённая к краю экрана. Разделяет поведение dialog: телепортированное содержимое, overlay, блокировка прокрутки, захват фокуса, закрытие по Escape и backdrop. Край выбирается пропом side.',
    ],
    'examples' => [
        'basic-sheet' => [
            'title' => 'Базовый sheet',
            'description' => 'Поместите Sheet Trigger и Sheet Content внутрь Sheet. Сторона по умолчанию right. При открытии фокус переходит в панель; Escape, клик по overlay или кнопка закрытия закрывают её; фокус возвращается к триггеру.',
            'note' => 'У триггера есть aria-haspopup="dialog" и aria-expanded; у панели — role="dialog", aria-modal="true", data-side и data-state. Overlay и панель телепортируются в body.',
        ],
        'all-four-sides' => [
            'title' => 'Все четыре стороны',
            'description' => 'Установите side в right (по умолчанию), left, top или bottom. Левый и правый sheet заполняют высоту; верхний и нижний — ширину. У каждого sheet своё состояние, и их можно открывать независимо.',
        ],
        'sheet-without-corner-close-button' => [
            'title' => 'Sheet без кнопки закрытия в углу',
            'description' => 'Установите show-close в false у Sheet Content, чтобы скрыть X в углу. В футере остаются собственные элементы управления закрытием.',
        ],
    ],
    'api' => [
        'x-ui::sheet' => [
            'description' => 'отображает модальную боковую панель с телепортированным overlay и управлением фокусом.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'open' => 'Начальное состояние открытия.',
            ],
            'slots' => [
                'default' => 'Sheet Trigger и Sheet Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::sheet-trigger</code> — открывает sheet; проп <code>disabled</code>.</li>
        <li><code>x-ui::sheet-content</code> — телепортированная панель; пропы <code>side</code> (<code>right</code> по умолчанию, <code>left</code>, <code>top</code>, <code>bottom</code>) и <code>showClose</code> (по умолчанию true).</li>
        <li><code>x-ui::sheet-header</code>, <code>x-ui::sheet-title</code>, <code>x-ui::sheet-description</code>, <code>x-ui::sheet-footer</code> — части раскладки.</li>
        <li><code>x-ui::sheet-close</code> — кнопка, закрывающая sheet.</li>
      </ul>
      <p class="mt-2">Поведение совпадает с Dialog: блокировка прокрутки body, переход фокуса к первому фокусируемому элементу, захват Tab, закрытие по Escape и backdrop, восстановление фокуса к триггеру. Закрывается с помощью <code>hide()</code>; открывается триггером или <code>show($event)</code>. Левый и правый sheet имеют <code>w-3/4</code> до <code>sm:max-w-sm</code>; верхний и нижний заполняют ширину.</p>',
        ],
    ],
];
