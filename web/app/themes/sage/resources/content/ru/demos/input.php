<?php

return [
    'prose' => [
        'p1' => 'Input — нативное однострочное поле со стилями Tailwind для состояний фокуса, отключения и невалидности. Он принимает все нативные атрибуты, нативные события и Alpine <code>x-model</code>.',
    ],
    'examples' => [
        'basic-input-and-types' => [
            'title' => 'Базовый input и типы',
            'description' => 'Задайте type, чтобы получить нативное поведение браузера: проверку email, скрытие текста пароля, числовые элементы управления и так далее. Используйте value для начального значения и placeholder для подсказки.',
        ],
        'file-input' => [
            'title' => 'Файловый input',
            'description' => 'Используйте type="file", чтобы выбирать файлы. Input стилизует нативную кнопку файла через вариант file: и сохраняет имя выбранного файла рядом с ней.',
        ],
        'states-disabled-readonly-invalid' => [
            'title' => 'Состояния: disabled, readonly, invalid',
            'description' => 'Disabled блокирует взаимодействие и приглушает поле. readOnly сохраняет значение видимым и фокусируемым, но не редактируемым. aria-invalid="true" добавляет границу и кольцо destructive для ошибок валидации.',
        ],
        'with-field-label-and-error' => [
            'title' => 'С Field, Label и ошибкой',
            'description' => 'Оберните input в Field, чтобы добавить метку, описание и сообщение валидации. Описание и ошибка располагаются под полем с равными отступами.',
            'note' => 'Передайте <code>aria-invalid=&quot;true&quot;</code> в input и <code>invalid</code> в Field, или используйте <code>FieldError</code> с массивом сообщений. Больше примеров — на странице Field.',
        ],
        'live-value-and-character-counter' => [
            'title' => 'Живое значение и счётчик символов',
            'description' => 'Свяжите input через x-model, чтобы показать текущее значение и длину текста. maxlength ограничивает ввод в браузере, а счётчик показывает, сколько символов осталось.',
            'note' => '<code>x-model</code> работает, так как все дополнительные атрибуты передаются нативному input. Дополнительный JavaScript не нужен.',
        ],
        'size-shape-and-custom-classes' => [
            'title' => 'Размер, форма и собственные классы',
            'description' => 'У Input один размер по умолчанию (h-8). Меняйте высоту, ширину или форму Tailwind-классами. Класс объединяется с базовыми стилями.',
        ],
        'native-form-validation' => [
            'title' => 'Нативная валидация формы',
            'description' => 'Input работает внутри обычной HTML-формы. required и type="email" запускают проверку браузера до отправки; обработчик submit выполняется только при валидных данных.',
        ],
        'number-input' => [
            'title' => 'Числовой input',
            'description' => 'type="number" показывает нативные стрелки увеличения и уменьшения. Поддерживаются min, max и step; браузер блокирует значения вне диапазона при отправке формы.',
            'note' => 'Стрелки стилизованы через CSS и сохраняют нативное поведение в Chrome, Firefox и Safari.',
        ],
        'date-and-time' => [
            'title' => 'Дата и время',
            'description' => 'Нативные элементы управления для date, datetime-local и time. Иконки и календари браузера сохраняются; внутренние отступы подобраны, чтобы текст не перекрывался.',
        ],
        'other-types' => [
            'title' => 'Другие типы',
            'description' => 'Поддерживаются color, range, url, tel, month, week и hidden. Для hidden input стили не применяются, а range и color используют нативные элементы управления.',
        ],
    ],
    'api' => [
        'x-ui::input' => [
            'description' => 'отображает нативный input с базовыми стилями поля.',
            'props' => [
                'type' => 'Нативный тип input: text, email, password, number, search, url, tel, file и другие.',
                'value' => 'Нативный атрибут value; передаётся вместе с атрибутами.',
                'class' => 'Объединяется с базовыми классами (высота, радиус, ширина, границы).',
                'other attributes' => 'Все нативные атрибуты input передаются в input: id, name, placeholder, required, disabled, readonly, min, max, maxlength, pattern, autocomplete, aria-*, x-model, x-on:*.',
            ],
            'events' => [
                'input / change' => 'Нативные события input. Используйте x-on:input или x-model на компоненте.',
            ],
            'notes' => 'У Input нет собственного JavaScript. Стили фокуса используют <code>focus-visible</code>; ошибки валидации используют <code>aria-invalid=&quot;true&quot;</code>. Вариантов размера нет: меняйте высоту или ширину Tailwind-классами. Для иконок-дополнений и кнопок используйте <code>x-ui::input-group</code>.',
        ],
    ],
];
