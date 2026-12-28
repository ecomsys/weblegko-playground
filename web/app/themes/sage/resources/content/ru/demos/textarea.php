<?php

return [
    'prose' => [
        'p1' => 'Textarea — нативное многострочное поле. Оно растёт вместе с содержимым благодаря <code>field-sizing-content</code>, начинается с минимальной высоты и принимает все нативные атрибуты и директивы Alpine.',
    ],
    'examples' => [
        'basic-textarea' => [
            'title' => 'Базовый textarea',
            'description' => 'Задайте rows для начальной высоты, placeholder для подсказки, а начальное значение поместите внутрь слота компонента.',
        ],
        'states-disabled-readonly-invalid' => [
            'title' => 'Состояния: disabled, readonly, invalid',
            'description' => 'Disabled приглушает поле и блокирует редактирование. readOnly сохраняет текст читаемым и выделяемым. aria-invalid="true" показывает границу и кольцо destructive.',
        ],
        'with-field-and-error' => [
            'title' => 'С Field и ошибкой',
            'description' => 'Соберите Textarea с Field, чтобы добавить метку, описание и сообщение валидации. Текст ошибки объявляется с role="alert".',
        ],
        'auto-growing-textarea' => [
            'title' => 'Автоувеличивающийся textarea',
            'description' => 'Базовый класс field-sizing-content позволяет textarea расти по мере переноса текста. Добавьте текст в пример, чтобы увидеть изменение размера без полос прокрутки.',
            'note' => '<code>field-sizing-content</code> поддерживается в браузерах на базе Chromium. В других браузерах textarea откатывается к обычному прокручиваемому полю с высотой <code>rows</code>.',
        ],
        'live-character-counter' => [
            'title' => 'Живой счётчик символов',
            'description' => 'Свяжите textarea через x-model и maxlength, чтобы показать живую длину. Используйте тот же паттерн для предпросмотра или включения кнопки отправки только при наличии текста.',
        ],
        'custom-height-and-resize' => [
            'title' => 'Своя высота и изменение размера',
            'description' => 'Переопределяйте минимальную высоту классом min-h-*. Textarea по умолчанию использует ручку изменения размера браузера; добавьте resize-none или resize-y, чтобы изменить это.',
        ],
    ],
    'api' => [
        'x-ui::textarea' => [
            'description' => 'отображает нативный textarea с базовыми стилями поля.',
            'props' => [
                'class' => 'Объединяется с базовыми классами (высота, изменение размера, ширина).',
                'other attributes' => 'Все нативные атрибуты textarea: id, name, rows, placeholder, maxlength, required, disabled, readonly, aria-*, x-model, x-on:*.',
            ],
            'events' => [
                'input / change' => 'Нативные события textarea. Используйте x-on:input или x-model.',
            ],
            'slots' => [
                'default' => 'Начальное текстовое содержимое textarea.',
            ],
            'notes' => 'У Textarea нет собственного JavaScript. Он использует <code>field-sizing-content</code> и <code>min-h-16</code>, поэтому растёт вместе с содержимым. Ошибки валидации используют <code>aria-invalid=&quot;true&quot;</code>. Для дополнений и кнопок используйте <code>x-ui::input-group-textarea</code>.',
        ],
    ],
];
