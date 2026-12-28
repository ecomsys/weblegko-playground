<?php

return [
    'prose' => [
        'p1' => 'Command — searchable command palette. Он фильтрует элементы по мере ввода и поддерживает группы, разделители, сочетания и клавиатурную навигацию. Это не модальное окно: поместите его в Dialog или Popover, когда нужен overlay.',
    ],
    'examples' => [
        'basic-command-palette' => [
            'title' => 'Базовая command palette',
            'description' => 'Поместите Command Input и Command List внутрь Command. Ввод в поле фильтрует элементы; каждое введённое слово должно совпадать со значением или текстом элемента. ArrowDown и ArrowUp перемещают активный элемент, Home и End переходят к первому и последнему, а Enter выбирает активный. Фокус остаётся в поле во время навигации.',
            'note' => 'У активного элемента есть <code>data-selected=&quot;true&quot;</code> и <code>aria-selected=&quot;true&quot;</code>. Выбор элемента помечает его <code>data-checked=&quot;true&quot;</code> и генерирует <code>ui-command-select</code> со значением элемента. Этот превью показывает последнее выбранное значение.',
        ],
        'filter-by-value-and-custom-empty-state' => [
            'title' => 'Фильтрация по value и собственный пустой state',
            'description' => 'Установите value у Command Item, чтобы контролировать поиск, например когда метка содержит сочетание. Группы без совпадающих элементов скрываются автоматически. Когда ни один элемент не совпадает, Command Empty показывает содержимое слота вместо текста по умолчанию.',
        ],
    ],
    'api' => [
        'x-ui::command' => [
            'description' => 'отображает searchable command palette с группами и клавиатурной навигацией.',
            'props' => [
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'events' => [
                'ui-command-select' => 'Генерируется при выборе элемента кликом или Enter.',
            ],
            'slots' => [
                'default' => 'Command Input, Command List и группы, элементы и разделители внутри него.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::command-input</code> — поле поиска с иконкой поиска; пропы <code>placeholder</code> (по умолчанию <code>Type a command or search...</code>) и <code>disabled</code>. Остальные HTML-атрибуты передаются внутреннему input.</li>
        <li><code>x-ui::command-list</code> — прокручиваемый список; <code>max-height</code> 18rem.</li>
        <li><code>x-ui::command-empty</code> — сообщение, показываемое, когда ни один элемент не совпадает; использует <code>No results found.</code>, если слот пуст.</li>
        <li><code>x-ui::command-group</code> — обёртка <code>role=&quot;group&quot;</code> с необязательным <code>heading</code> (также используется как <code>aria-label</code>). Группа скрывается, когда в ней нет совпадающих элементов.</li>
        <li><code>x-ui::command-item</code> — выбираемая строка с <code>role=&quot;option&quot;</code>; пропы <code>value</code> и <code>disabled</code>. Если <code>value</code> опущен, используется обрезанный текст слота; задавайте <code>value</code>, когда слот содержит сочетание. Выбранный элемент получает <code>data-checked=&quot;true&quot;</code> и иконку check; активный — <code>data-selected=&quot;true&quot;</code> и <code>aria-selected=&quot;true&quot;</code>.</li>
        <li><code>x-ui::command-separator</code> — линия <code>role=&quot;separator&quot;</code> между группами.</li>
        <li><code>x-ui::command-shortcut</code> — подсказка сочетания, выровненная по правому краю, внутри элемента.</li>
      </ul>
      <p class="mt-2">Поведение: ввод фильтрует элементы без учёта регистра; каждое слово запроса должно совпадать со <code>value</code> элемента или его текстом. Клавиатурная навигация сохраняет фокус в поле. ArrowDown и ArrowUp циклически перемещаются по видимым включённым элементам, Home и End переходят к первому и последнему, Enter выбирает активный, а наведение на элемент делает его активным. Отключённые элементы всё ещё показываются при совпадении, но клавиатурная навигация и клики их пропускают. Выбор элемента генерирует <code>ui-command-select</code> с <code>value</code> и помечает его как checked; Command не закрывается и не очищается сам, поэтому открывайте его из собственной кнопки, Dialog или Popover. У Command нет собственного обработчика Escape.</p>',
        ],
    ],
];
