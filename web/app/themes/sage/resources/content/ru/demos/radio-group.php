<?php

return [
    'prose' => [
        'p1' => 'Radio Group — набор нативных radio-полей, разделяющих одно имя и значение. Выбрана только одна опция, стрелки перемещают выбор, а группа отправляет <code>ui-radio-group-change</code> при изменении значения. Используйте <code>orientation</code> для переключения между вертикальной и горизонтальной раскладкой.',
    ],
    'examples' => [
        'basic-group' => [
            'title' => 'Базовая группа',
            'description' => 'Задайте name и начальное значение группе. У каждого Radio Group Item есть value и необязательный id; связывайте метки через for. В группе одновременно checked только один radio.',
        ],
        'states' => [
            'title' => 'Состояния',
            'description' => 'Checked, unchecked, disabled unchecked и disabled checked. Выбранный круг использует цвет primary в светлой и тёмной темах, а внутренняя точка — цвет primary foreground. Фокус табом показывает кольцо.',
        ],
        'horizontal-and-vertical-orientation' => [
            'title' => 'Горизонтальная и вертикальная ориентация',
            'description' => 'Установите orientation в horizontal, чтобы получить flex-строку с переносом, или оставьте раскладку по умолчанию vertical (grid). Корень получает data-orientation и aria-orientation. Для большего числа колонок добавьте классы grid-cols-* к вертикальной группе.',
        ],
        'disabled-items' => [
            'title' => 'Отключённые элементы',
            'description' => 'Установите disabled на один элемент, чтобы заблокировать его, или отключите всю группу с помощью fieldset и нативных атрибутов disabled. Отключённые опции пропускаются стрелками.',
        ],
        'with-field-set-and-descriptions' => [
            'title' => 'С Field Set и описаниями',
            'description' => 'Соберите Radio Group с Field Set, Field Legend и горизонтальными строками Field, чтобы добавить заголовок и описание к каждой опции. Это рекомендуемая раскладка для страниц настроек.',
        ],
        'reaction-on-change' => [
            'title' => 'Реакция на изменение',
            'description' => 'Слушайте ui-radio-group-change, чтобы показать текущее значение или загрузить связанные поля. В detail события есть выбранное значение-строка.',
        ],
        'keyboard-navigation' => [
            'title' => 'Клавиатурная навигация',
            'description' => 'Нативные radio-поля сами обрабатывают клавиатуру: Tab входит в группу, стрелки перемещают выбор к предыдущей или следующей включённой опции, а Space выбирает сфокусированную опцию. В горизонтальной группе используйте стрелки Left/Right; в вертикальной — Up/Down. Отключённые опции пропускаются.',
        ],
        'form-submission' => [
            'title' => 'Отправка формы',
            'description' => 'Каждая опция — нативный radio-ввод с общим name, поэтому выбранное значение включается в FormData без скрытого поля. Форма ниже показывает отправленное значение.',
        ],
    ],
    'api' => [
        'x-ui::radio-group' => [
            'description' => 'отображает контейнер role="radiogroup" с общим значением Alpine и нативными radio-полями.',
            'props' => [
                'name' => 'Общий атрибут name нативных radio-полей.',
                'value' => 'Начальное выбранное значение.',
                'orientation' => 'Направление раскладки: vertical (grid) или horizontal (flex-строка). Задаёт data-orientation и aria-orientation.',
                'class' => 'Объединяется с базовыми классами: grid w-full gap-2 для vertical, flex w-full flex-row flex-wrap items-center gap-2 для horizontal. Добавляйте классы grid-cols-* для вертикальной группы с несколькими колонками.',
            ],
            'events' => [
                'ui-radio-group-change' => 'Генерируется при изменении выбранного значения (клик, метка, клавиатура или обновление x-model). Всплывает.',
            ],
            'slots' => [
                'default' => 'Элементы Radio Group Item, обычно обёрнутые в flex-строку с Label.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпонент: x-ui::radio-group-item</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>value</code> (строка, обязательно) — значение, отправляемое при выборе этой опции.</li>
        <li><code>id</code> (строка, необязательно) — id нативного input для <code>label for</code>.</li>
        <li><code>disabled</code> (bool) — блокирует эту опцию и пропускает её в клавиатурной навигации.</li>
      </ul>
      <p class="mt-2">Каждый элемент отображает скрытый нативный radio-input с <code>x-model=&quot;value&quot;</code>, поэтому работают нативное клавиатурное поведение, одиночный выбор на name и отправка формы. Выбранные круги используют <code>primary</code> как фон и <code>primary-foreground</code> как внутреннюю точку в обеих светлой и тёмной темах. <code>class</code> применяется к визуальному кругу; остальные атрибуты идут в input. Отдельного пропа description нет: используйте <code>Field</code> с <code>FieldContent</code> для описаний. Группа неконтролируемая: задайте начальный <code>value</code> и слушайте <code>ui-radio-group-change</code> для обновлений.</p>',
        ],
    ],
];
