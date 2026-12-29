<?php

return [
    'prose' => [
        'p1' => 'Select — пользовательский listbox с триггером, меню, группами и поддержкой клавиатуры. Он хранит выбранное значение и метку в Alpine, отправляет <code>ui-select-change</code> и добавляет скрытое поле для форм.',
    ],
    'examples' => [
        'basic-select' => [
            'title' => 'Базовый select',
            'description' => 'Поместите Select Trigger и Select Content внутрь Select. Триггер показывает placeholder, пока пользователь не выберет элемент. Стрелки, Enter, Space, Home, End, Escape и type-ahead по буквам работают внутри меню.',
        ],
        'groups-labels-and-separators' => [
            'title' => 'Группы, метки и разделители',
            'description' => 'Оберните опции в Select Group с Select Label. Используйте Select Separator между группами или секциями. Установите disabled на опцию, чтобы оставить её видимой, но не выбираемой.',
            'note' => 'Содержимое триггера в этом примере — встроенный span значения, который отображает компонент. При наличии value и без пропа label метка берётся из соответствующей опции после старта Alpine.',
        ],
        'sizes-and-widths' => [
            'title' => 'Размеры и ширины',
            'description' => 'У Select Trigger два размера: default (h-8) и sm (h-7). Задавайте ширину Tailwind-классом на триггере или на корне Select.',
        ],
        'disabled-invalid-and-field' => [
            'title' => 'Disabled, invalid и Field',
            'description' => 'Установите disabled у Select, чтобы заблокировать триггер. Оберните select в Field с invalid, чтобы показать метку, описание и ошибку; установите aria-invalid="true" у триггера для получения границы и кольца destructive.',
        ],
        'reaction-on-change-and-programmatic-change' => [
            'title' => 'Реакция на изменение и программное изменение',
            'description' => 'Слушайте ui-select-change, чтобы обновлять собственное состояние. Кнопки устанавливают значение через setValue, что обновляет триггер и скрытое поле без открытия меню.',
            'note' => 'Чтобы изменить значение из кода, найдите корень Select и вызовите <code>Alpine.$data(root).setValue(\'archived\')</code>, или отправьте событие <code>ui-select-set</code> с <code>detail.value</code> на корень.',
        ],
        'long-list' => [
            'title' => 'Длинный список',
            'description' => 'Меню имеет максимальную высоту 16rem и прокручивается, когда список длинный. Держите длинные списки сгруппированными, чтобы пользователи могли быстрее их просматривать.',
        ],
        'form-submission' => [
            'title' => 'Отправка формы',
            'description' => 'Если задан name, Select отображает скрытое поле с текущим значением. Форма ниже отправляет значение и показывает, что содержит FormData после каждого изменения.',
        ],
    ],
    'api' => [
        'x-ui::select' => [
            'description' => 'отображает пользовательский listbox с триггером, меню и скрытым полем формы.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'name' => 'Имя поля формы для скрытого поля.',
                'value' => 'Начальное выбранное значение. Метка берётся из соответствующей опции, если не задан label.',
                'label' => 'Начальная метка триггера. Полезно для значений, которые не отображаются как видимые опции.',
                'placeholder' => 'Текст, показываемый в триггере, когда значение не выбрано.',
                'disabled' => 'Отключает триггер и блокирует открытие.',
            ],
            'events' => [
                'ui-select-change' => 'Генерируется, когда пользователь выбирает опцию. Всплывает.',
            ],
            'slots' => [
                'default' => 'Select Trigger и Select Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::select-trigger</code> — кнопка combobox; проп <code>size</code> (<code>default</code>, <code>sm</code>). Добавляйте классы ширины здесь. Триггер отображает метку значения, placeholder или текст выбранной опции с иконкой chevron.</li>
        <li><code>x-ui::select-content</code> — панель listbox; открывается по клику на триггер, закрывается по Escape, Tab или клику снаружи.</li>
        <li><code>x-ui::select-item</code> — опция; пропы <code>value</code> (обязательно) и <code>disabled</code>. Показывает иконку check при выборе.</li>
        <li><code>x-ui::select-group</code>, <code>x-ui::select-label</code>, <code>x-ui::select-separator</code> — группировка.</li>
      </ul>
      <p class="mt-2">Клавиатура: стрелки Up/Down, Home, End, Enter/Space, Escape и type-ahead по буквам. Программное изменение: <code>Alpine.$data(root).setValue(value)</code> или событие <code>ui-select-set</code> с <code>detail.value</code>. Триггер имеет <code>role=&quot;combobox&quot;</code> и <code>aria-expanded</code>; элементы имеют <code>role=&quot;option&quot;</code> и <code>aria-selected</code>. Скрытое поле делает значение частью FormData.</p>',
        ],
    ],
];
