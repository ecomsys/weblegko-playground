<?php

return [
    'prose' => [
        'p1' => 'Input Group оборачивает input или textarea дополнениями: иконками, текстовыми префиксами и суффиксами, подсказками клавиш и кнопками. Дополнения выравниваются в начале или конце строки либо сверху и снизу блока.',
    ],
    'examples' => [
        'leading-icon' => [
            'title' => 'Ведущая иконка',
            'description' => 'Поместите Input Group Addon с иконкой перед input. Дополнение выравнивается в начале и не получает события указателя на иконке, поэтому клики переводят фокус в input.',
            'note' => 'Клик по текстовому дополнению или пустому пространству дополнения автоматически переводит фокус на элемент управления. Кнопки и ссылки внутри дополнения сохраняют собственное поведение клика.',
        ],
        'text-prefix-and-suffix' => [
            'title' => 'Текстовый префикс и суффикс',
            'description' => 'Используйте Input Group Text для префикса протокола, суффикса домена или единицы измерения. Текст остаётся приглушённым и не сжимается.',
        ],
        'keyboard-shortcut-hint' => [
            'title' => 'Подсказка сочетания клавиш',
            'description' => 'Покажите подсказку сочетания справа от поля поиска. Kbd внутри дополнения автоматически получает компактные отступы.',
        ],
        'inline-button' => [
            'title' => 'Встроенная кнопка',
            'description' => 'Используйте Input Group Button внутри конечного дополнения для действий вроде отправки, очистки или голосового ввода. По умолчанию это маленькая ghost-кнопка; икон-only кнопкам задавайте aria-label.',
            'note' => 'Input Group Button расширяет Button, поэтому также принимает <code>variant</code>, <code>size</code>, <code>type</code> и <code>href</code>.',
        ],
        'textarea-with-live-counter' => [
            'title' => 'Textarea с живым счётчиком',
            'description' => 'Для многострочного содержимого используйте Input Group Textarea и дополнение block-end. Дополнение располагается под textarea и может содержать счётчик и кнопку отправки.',
            'note' => 'Клик по тексту дополнения block-end переводит фокус в textarea. Счётчик обновляется через <code>x-model</code>.',
        ],
        'block-start-addon' => [
            'title' => 'Дополнение block-start',
            'description' => 'Используйте align="block-start", чтобы разместить метку или подсказку над input внутри той же границы. Это полезно для встроенных карточек и командных полей.',
        ],
        'invalid-and-disabled' => [
            'title' => 'Invalid и disabled',
            'description' => 'Поставьте aria-invalid="true" на элемент управления, и вся группа покажет кольцо destructive. Отключённый input также приглушает свои дополнения.',
        ],
    ],
    'api' => [
        'x-ui::input-group' => [
            'description' => 'отображает рамочную группу, содержащую один input или textarea и его дополнения.',
            'props' => [
                'class' => 'Объединяется с базовыми классами. Ширина управляется классами вроде w-full или max-w-sm.',
                'other attributes' => 'Передаётся корневому div (role="group").',
            ],
            'slots' => [
                'default' => 'Input Group Input или Textarea плюс элементы Input Group Addon.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::input-group-input</code> — элемент управления input; проп <code>type</code> (по умолчанию <code>text</code>).</li>
        <li><code>x-ui::input-group-textarea</code> — элемент управления textarea.</li>
        <li><code>x-ui::input-group-addon</code> — обёртка для иконок, текста или кнопок; проп <code>align</code>: <code>inline-start</code> (по умолчанию), <code>inline-end</code>, <code>block-start</code>, <code>block-end</code>. Клик по неинтерактивному содержимому переводит фокус на элемент управления.</li>
        <li><code>x-ui::input-group-text</code> — приглушённый префикс, суффикс, метка или счётчик.</li>
        <li><code>x-ui::input-group-button</code> — расширяет Button со значениями по умолчанию <code>variant=&quot;ghost&quot;</code> и <code>size=&quot;xs&quot;</code>; также поддерживает <code>href</code> и <code>as=&quot;a&quot;</code>.</li>
      </ul>
      <p class="mt-2">Alpine data <code>uiInputGroupAddon</code> обрабатывает клик по дополнению для перевода фокуса. Пользовательских событий нет. Высота группы определяется элементом управления (<code>h-8</code>), а группы textarea растут вместе с содержимым.</p>',
        ],
    ],
];
