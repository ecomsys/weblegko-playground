<?php

return [
    'prose' => [
        'p1' => 'Code Block отображает исходный код или вывод терминала с необязательными номерами строк, переносом, копированием и заголовком или футером. Используйте для документации, логов и превью. Это стилизованный контейнер с прокручиваемой областью фокуса; подсветка синтаксиса не включена, поэтому код отрисовывается как обычный текст.',
    ],
    'examples' => [
        'code-with-line-numbers-and-copy-button' => [
            'title' => 'Код с номерами строк и кнопкой копирования',
            'description' => 'Передайте code в Code Block Content с line-numbers. Кнопка копирования копирует переданное значение и показывает состояние copied. Заголовок может содержать заголовок и действия.',
            'note' => 'Code Block Content доступен для фокуса через tabindex=0 и прокручивается горизонтально, когда содержимое широкое. Кнопка копирования использует состояние Alpine и сбрасывается через короткую задержку.',
        ],
        'wrapped-terminal-output' => [
            'title' => 'Перенесённый вывод терминала',
            'description' => 'Используйте wrap у Code Block Content, чтобы переносить длинные строки вместо прокрутки. Действия можно разместить прямо в Code Block; они появляются при наведении или фокусе.',
            'note' => 'Code Block Actions абсолютно позиционируется в правом верхнем углу, когда используется напрямую внутри Code Block. Он становится видимым при наведении, focus-within и на грубых указателях.',
        ],
        'manual-lines-and-diff' => [
            'title' => 'Ручные строки и diff',
            'description' => 'Без code Code Block Content отрисовывает свой слот. Code Block Line может помечать добавленные, удалённые или подсвеченные строки, а variant меняет цвет. Кнопку копирования можно использовать и отдельно со значением.',
            'note' => 'Номера строк не генерируются для ручного содержимого Code Block Line; используйте проп code или добавьте собственные номера. Code Block поддерживает варианты default и destructive.',
        ],
    ],
    'api' => [
        'x-ui::code-block' => [
            'description' => 'стилизованный контейнер для кода, логов и вывода терминала.',
            'props' => [
                'variant' => 'default (ограниченная поверхность) или destructive (граница/текст destructive).',
                'size' => 'default или sm. sm использует меньшие отступы и text-xs.',
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'slots' => [
                'default' => 'Code Block Header, Content, Footer и Actions.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::code-block-header</code> — верхняя строка для заголовка и действий; добавляет отступы и расстояния. <code>x-ui::code-block-title</code> — обрезанный заголовок с поддержкой иконок. <code>x-ui::code-block-actions</code> — кластер действий; абсолютно позиционируется в правом верхнем углу, когда размещён напрямую в Code Block.</li>
        <li><code>x-ui::code-block-content</code> — фокусируемый <code>pre</code> с <code>tabindex=0</code>; пропы <code>code</code> (string|null), <code>wrap</code> (bool, переносит длинные строки), <code>line-numbers</code> (bool), <code>start-line</code> (int, по умолчанию 1). Отрисовывает строки с <code>counter-increment</code>, когда номера включены; иначе отрисовывает сырой код или слот.</li>
        <li><code>x-ui::code-block-line</code> — ручная строка; проп <code>variant</code> default, added, removed или highlighted. <code>x-ui::code-block-copy-button</code> — кнопка с Alpine <code>uiCopyButton</code>; проп <code>value</code> (string|null) копируется; показывает состояние copied и сбрасывается через 2с.</li>
        <li><code>x-ui::code-block-footer</code> — нижняя строка для метаданных или действий.</li>
      </ul>
      <p class="mt-2">A11y: Code Block Content — фокусируемый <code>pre</code> с <code>dir=&quot;ltr&quot;</code>, поэтому пользователи клавиатуры могут его прокручивать. У кнопки копирования есть <code>aria-label</code>, который меняется на Copied, и <code>aria-live</code> sr-only span. Код — обычный текст, не подсвеченный синтаксисом; если добавляете подсветку, сохраняйте семантику кода и контраст. Событий, кроме копирования, у компонента нет.</p>
      <p class="mt-2">Ограничения: нет подсветки синтаксиса, определения языка, сворачивания или API выбора. Кнопка копирования копирует только свой <code>value</code>; если его опустить, ничего не копируется. Действия скрыты до наведения/фокуса, кроме грубых указателей. Ручные строки не получают автоматические номера строк. Code Block имеет встроенный макет и не порталится; его overflow обрезается корнем.</p>',
        ],
    ],
];
