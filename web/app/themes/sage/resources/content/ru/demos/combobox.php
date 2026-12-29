<?php

return [
    'prose' => [
        'p1' => 'Combobox объединяет текстовое поле с фильтруемым listbox. Пользователь может вводить текст для фильтрации, выбирать элемент мышью или клавиатурой и очищать значение. Выбранное значение отправляется в скрытое поле для форм.',
    ],
    'examples' => [
        'basic-combobox' => [
            'title' => 'Базовый combobox',
            'description' => 'Поместите Combobox Input и Combobox Content внутрь Combobox. Ввод фильтрует элементы; стрелки Up/Down перемещают активный элемент, Enter выбирает его, а Escape закрывает список. Отключённый элемент остаётся видимым, но не может быть выбран.',
            'note' => 'У поля есть <code>role=&quot;combobox&quot;</code>, <code>aria-expanded</code> и <code>aria-autocomplete=&quot;list&quot;</code>; у элементов — <code>role=&quot;option&quot;</code> и <code>aria-selected</code>. Пустое сообщение показывается, когда ни один элемент не совпадает с запросом.',
        ],
        'initial-value-clear-button-and-trigger' => [
            'title' => 'Начальное значение, кнопка очистки и триггер',
            'description' => 'Установите value, чтобы показать начальный элемент. У Combobox Input есть showClear для добавления кнопки очистки и showTrigger (включён по умолчанию) для добавления кнопки chevron. Когда значение выбрано, кнопка очистки заменяет chevron; очистка снова показывает список.',
        ],
        'groups-labels-and-separators' => [
            'title' => 'Группы, метки и разделители',
            'description' => 'Оберните элементы в Combobox Group с Combobox Label. Группы скрываются автоматически, когда ни один из их элементов не совпадает с запросом. Используйте Combobox Separator между группами.',
        ],
        'disabled-combobox' => [
            'title' => 'Отключённый combobox',
            'description' => 'Установите disabled у Combobox, чтобы заблокировать ввод, открытие и очистку. Поле и кнопки показывают состояние disabled, а список остаётся закрытым.',
        ],
        'reaction-on-change-and-programmatic-change' => [
            'title' => 'Реакция на изменение и программное изменение',
            'description' => 'Слушайте ui-combobox-change, чтобы прочитать value и label. Кнопки вызывают setValue на корне Combobox; setValue обновляет поле, отметки и скрытое поле без открытия списка.',
            'note' => 'Чтобы изменить значение из кода, найдите корень Combobox и вызовите <code>Alpine.$data(root).setValue(\'blueberry\')</code>, или отправьте событие <code>ui-combobox-set</code> с <code>detail.value</code> на корень.',
        ],
        'form-submission' => [
            'title' => 'Отправка формы',
            'description' => 'Если задан name, Combobox отображает скрытое поле с выбранным значением. Форма ниже показывает, что содержит FormData после каждого изменения.',
        ],
    ],
    'api' => [
        'x-ui::combobox' => [
            'description' => 'отображает фильтруемый combobox с полем, всплывающим listbox и скрытым полем формы.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'name' => 'Имя поля формы для скрытого поля.',
                'value' => 'Начальное выбранное значение. Метка берётся из соответствующего элемента.',
                'placeholder' => 'Placeholder поля.',
                'disabled' => 'Отключает ввод, открытие и очистку.',
            ],
            'events' => [
                'ui-combobox-change' => 'Генерируется, когда пользователь выбирает или очищает элемент. Всплывает.',
            ],
            'slots' => [
                'default' => 'Combobox Input и Combobox Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::combobox-input</code> — поле с обёрткой; пропы <code>showTrigger</code> (по умолчанию true) и <code>showClear</code> (по умолчанию false). Обёртка получает классы кольца focus-visible.</li>
        <li><code>x-ui::combobox-content</code> — всплывающая панель, показываемая при открытии.</li>
        <li><code>x-ui::combobox-list</code> — прокручиваемый listbox (<code>role=&quot;listbox&quot;</code>).</li>
        <li><code>x-ui::combobox-item</code> — опция; пропы <code>value</code> (обязательно), <code>disabled</code>. Показывает иконку check при выборе.</li>
        <li><code>x-ui::combobox-group</code>, <code>x-ui::combobox-label</code>, <code>x-ui::combobox-separator</code> — группировка; группы скрываются, когда ни один элемент не совпадает.</li>
        <li><code>x-ui::combobox-empty</code> — сообщение о пустоте, показываемое, когда ни один элемент не виден; текст по умолчанию "No items found.".</li>
      </ul>
      <p class="mt-2">Клавиатура: ввод для фильтрации, стрелки Up/Down для перемещения, Home/End, Enter для выбора, Escape для закрытия, Tab для закрытия. Программное изменение: <code>Alpine.$data(root).setValue(value)</code> или событие <code>ui-combobox-set</code> с <code>detail.value</code>. Список снова показывает все элементы, когда текст поля совпадает с выбранной меткой.</p>',
        ],
    ],
];
