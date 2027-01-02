<?php

return [
    'prose' => [
        'p1' => 'Field — обёртка раскладки для одного элемента управления формы: метка, элемент управления, описание и сообщение об ошибке. Поддерживает вертикальную, горизонтальную и адаптивную ориентацию, состояние invalid и полный набор подкомпонентов для групп, fieldset и радиогрупп.',
    ],
    'examples' => [
        'basic-field' => [
            'title' => 'Базовый field',
            'description' => 'Поместите Field Label, элемент управления и Field Description внутрь Field. Метка и описание получают равномерные вертикальные отступы и остаются читаемыми при любой ширине.',
        ],
        'validation-errors' => [
            'title' => 'Ошибки валидации',
            'description' => 'Установите invalid у Field, aria-invalid="true" у элемента управления и передайте сообщения в Field Error. Одно сообщение отображается как текст; несколько сообщений — как список. Добавьте Field Description для дополнительного контекста.',
            'note' => '<code>Field Error</code> также может принимать массив строк из валидации, например <code>:errors="$errors->get(\'username\')"</code>. Контейнер имеет <code>role="alert"</code>, поэтому скринридеры объявляют новые ошибки.',
        ],
        'interactive-validation' => [
            'title' => 'Интерактивная валидация',
            'description' => 'Клиентская форма на Alpine.js. Валидация выполняется при вводе и при отправке. Ошибки связываются с полями через aria-invalid и aria-describedby; предусмотрены состояние успеха и сброс.',
            'note' => 'Сервер не задействован: всё состояние хранится в Alpine. Field Error сохраняет role="alert", поэтому скринридеры объявляют новые ошибки.',
        ],
        'field-group' => [
            'title' => 'Field Group',
            'description' => 'Field Group складывает несколько полей с большим отступом. Он также является контекстом container query, который использует адаптивная ориентация.',
        ],
        'horizontal-with-checkbox' => [
            'title' => 'Горизонтальный с чекбоксом',
            'description' => 'Используйте orientation="horizontal", чтобы разместить чекбокс или переключатель рядом с текстом. Field Content содержит Field Title и Field Description; элемент управления выравнивается по верхней строке.',
        ],
        'responsive-orientation' => [
            'title' => 'Адаптивная ориентация',
            'description' => 'orientation="responsive" размещает метку и элемент управления в одной строке, когда Field Group достаточно широк, и складывает их на узких экранах. Измените размер окна, чтобы увидеть изменение.',
            'note' => 'Брейкпоинт — container query (<code>@md/field-group</code>), а не viewport query. Field Group должен быть родителем (или предком), чтобы предоставить контейнер.',
        ],
        'field-set-legend-and-separator' => [
            'title' => 'Field Set, Legend и Separator',
            'description' => 'Field Set группирует связанные поля в fieldset. Field Legend отображает заголовок секции; variant="label" делает его меньше, как метку. Field Separator разделяет группы с необязательным текстовым маркером.',
        ],
        'radio-group-in-field-set' => [
            'title' => 'Радиогруппа в Field Set',
            'description' => 'Соберите Radio Group с Field Set и Field Legend. Каждая опция использует горизонтальный Field с описанием, поэтому вспомогательный текст и метка двигаются вместе.',
        ],
        'disabled-field' => [
            'title' => 'Отключённый field',
            'description' => 'Добавьте data-disabled="true" к Field, чтобы приглушить метку. Отключайте сам элемент управления нативным атрибутом disabled.',
        ],
    ],
    'api' => [
        'x-ui::field' => [
            'description' => 'отображает обёртку раскладки role="group" для одного элемента управления формы.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'orientation' => 'Раскладка: vertical, horizontal или responsive (одна строка в широких контейнерах Field Group).',
                'invalid' => 'Помечает поле как invalid: задаёт data-invalid и цвет текста destructive.',
                'data-disabled' => 'Передайте data-disabled="true", чтобы приглушить метки и метки вложенных полей.',
            ],
            'slots' => [
                'default' => 'Field Label, элемент управления и Field Description / Field Error.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::field-label</code> — нативная метка с отступами field; пропы: <code>for</code>.</li>
        <li><code>x-ui::field-description</code> — приглушённый вспомогательный текст.</li>
        <li><code>x-ui::field-error</code> — сообщение об ошибке с <code>role="alert"</code>; проп: <code>errors</code> (массив строк или объектов с ключом <code>message</code>); или используйте слот по умолчанию.</li>
        <li><code>x-ui::field-content</code> — flex-колонка для Field Title + Field Description в горизонтальных полях.</li>
        <li><code>x-ui::field-title</code> — заголовок, похожий на метку, для опций чекбокса, переключателя и радио.</li>
        <li><code>x-ui::field-group</code> — вертикальный стек с большим отступом; контекст container query для адаптивных полей.</li>
        <li><code>x-ui::field-set</code> — нативный fieldset; <code>x-ui::field-legend</code> — legend с пропом <code>variant</code> (<code>legend</code> или <code>label</code>).</li>
        <li><code>x-ui::field-separator</code> — разделитель с необязательным текстом в слоте по умолчанию.</li>
      </ul>
      <p class="mt-2">Все подкомпоненты передают атрибуты и не имеют JavaScript и событий.</p>',
        ],
    ],
];
