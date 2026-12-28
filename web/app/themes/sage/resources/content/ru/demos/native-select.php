<?php

return [
    'prose' => [
        'p1' => 'Native Select — стилизованный нативный <code>&lt;select&gt;</code>. Он использует меню браузера на любом устройстве, поддерживает группы опций, работает без JavaScript и отправляется напрямую с формой.',
    ],
    'examples' => [
        'basic-native-select' => [
            'title' => 'Базовый native select',
            'description' => 'Поместите элементы Native Select Option внутрь Native Select. Нативный select имеет иконку шеврона справа и сохраняет клавиатурное поведение браузера: стрелки, Home, End и type-ahead.',
            'note' => 'Используйте <code>aria-label</code>, если видимой метки нет. Для видимой метки оберните select в Field или свяжите Label через <code>for</code> и <code>id</code>.',
        ],
        'option-groups-and-disabled-options' => [
            'title' => 'Группы опций и отключённые опции',
            'description' => 'Используйте Native Select Opt Group с label для группировки опций. Установите disabled на отдельную опцию или на всю optgroup, чтобы заблокировать выбор.',
        ],
        'sizes-and-widths' => [
            'title' => 'Размеры и ширины',
            'description' => 'У Native Select два размера: default (h-8) и sm (h-7). Меняйте ширину Tailwind-классом на компоненте.',
        ],
        'disabled-invalid-and-field' => [
            'title' => 'Disabled, invalid и Field',
            'description' => 'Отключите select нативным атрибутом disabled. Используйте aria-invalid="true" для ошибок валидации и Field для добавления метки, описания и сообщения об ошибке.',
        ],
        'reactive-value-and-form-submission' => [
            'title' => 'Реактивное значение и отправка формы',
            'description' => 'Свяжите select через x-model, чтобы показать текущее значение, и отправьте тот же select в форме. Native Select принимает x-model и все атрибуты Alpine на элементе select.',
        ],
        'inside-a-form' => [
            'title' => 'Внутри формы',
            'description' => 'Native Select не требует JavaScript для отправки. Обработчик формы читает FormData, поэтому выбранное значение появляется как обычное поле формы.',
        ],
    ],
    'api' => [
        'x-ui::native-select' => [
            'description' => 'отображает обёртку со стилизованным нативным select и иконкой шеврона.',
            'props' => [
                'size' => 'Размер: default (h-8) или sm (h-7).',
                'class' => 'Применяется к обёртке; select занимает её ширину. Используйте классы w-*.',
                'other attributes' => 'Передаётся нативному select: id, name, required, disabled, multiple, aria-label, aria-invalid, x-model, x-on:*.',
            ],
            'events' => [
                'change' => 'Нативное событие change select; используйте x-on:change или x-model.',
            ],
            'slots' => [
                'default' => 'Элементы Native Select Option и Native Select Opt Group.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::native-select-option</code> — нативный <code>option</code>; атрибуты <code>value</code>, <code>disabled</code>, <code>selected</code> проходят насквозь.</li>
        <li><code>x-ui::native-select-optgroup</code> — нативный <code>optgroup</code>; атрибут/проп <code>label</code> и <code>disabled</code>.</li>
      </ul>
      <p class="mt-2">У Native Select нет собственного JavaScript. Он использует меню операционной системы, что лучше на мобильных устройствах и в плотных формах. Для пользовательского меню с иконками и type-ahead используйте <code>x-ui::select</code>.</p>',
        ],
    ],
];
