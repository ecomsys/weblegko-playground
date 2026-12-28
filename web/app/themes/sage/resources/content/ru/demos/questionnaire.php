<?php

return [
    'prose' => [
        'p1' => 'Questionnaire — многошаговая форма для постановки одного вопроса за раз. Она показывает один элемент на шаг, валидирует обязательные элементы, поддерживает пропуск, текст прогресса, сочетания для выбора и собирает ответы в один объект при отправке.',
    ],
    'examples' => [
        'multi-step-questionnaire' => [
            'title' => 'Многошаговый questionnaire',
            'description' => 'Каждый Questionnaire Item — один шаг. Прогресс показывает текущую позицию. Previous отключён на первом шаге; Next заменяется на Submit на последнем шаге; Skip появляется только для пропускаемых элементов. При отправке компонент скрывает вопросы и генерирует ui-questionnaire-submit с объектом ответов.',
            'note' => 'Обязательные элементы без выбранного варианта и без введённого текста показывают сообщение Questionnaire Error и фокусируют первый вариант. Enter в текстовом поле переходит к следующему шагу или отправляет. Сочетания 1/2/3 выбирают вариант, когда фокус не в текстовом поле.',
        ],
        'required-validation' => [
            'title' => 'Валидация обязательных полей',
            'description' => 'Обязательные элементы блокируют Next, пока у них нет выбранного варианта или непустого текстового поля. Текст ошибки берётся из атрибута message компонента error и снова скрывается при следующем изменении. Последний элемент — обязательное поле email; Submit валидирует его перед завершением.',
        ],
        'choice-shortcuts' => [
            'title' => 'Сочетания для выбора',
            'description' => 'Установите shortcut у варианта, чтобы показать подсказку клавиши. Нажатие этой клавиши выбирает вариант, пока фокус не находится в текстовом поле. Отключённые варианты игнорируют своё сочетание.',
            'note' => 'Сочетания используют один символ вроде <code>1</code> или <code>a</code>. Фокусируйте первый вариант с помощью Tab, затем нажимайте клавишу, или используйте сочетание, пока фокус где-то в questionnaire.',
        ],
        'custom-buttons-and-labels' => [
            'title' => 'Пользовательские кнопки и метки',
            'description' => 'Questionnaire Next, Previous, Skip и Submit расширяют Button, поэтому принимают variant, size и собственный текст слота. Используйте для другого тона или компактного макета.',
        ],
    ],
    'api' => [
        'x-ui::questionnaire' => [
            'description' => 'отображает многошаговую форму, показывающую по одному элементу questionnaire за раз.',
            'props' => [
                'class' => 'Применяется к элементу form.',
            ],
            'events' => [
                'ui-questionnaire-submit' => 'Генерируется при завершении со собранными ответами, ключами которых являются имена элементов.',
            ],
            'slots' => [
                'default' => 'Questionnaire Progress, элементы Questionnaire Item и Questionnaire Actions.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::questionnaire-progress</code> — счётчик шагов; текст обновляется автоматически ("Question 1 of 3", затем "Completed").</li>
        <li><code>x-ui::questionnaire-item</code> — один шаг; пропы <code>name</code> (обязательно), <code>required</code> (по умолчанию false), <code>skippable</code> (по умолчанию false).</li>
        <li><code>x-ui::questionnaire-title</code>, <code>x-ui::questionnaire-description</code> — заголовок и вспомогательный текст.</li>
        <li><code>x-ui::questionnaire-choices</code>, <code>x-ui::questionnaire-choice</code> — список вариантов; пропы choice: <code>value</code> (обязательно), <code>type</code> (<code>radio</code> по умолчанию, <code>checkbox</code>), <code>name</code> (необязательно; по умолчанию имя элемента), <code>checked</code>, <code>disabled</code>, <code>shortcut</code>. Используйте <code>x-ui::questionnaire-choice-description</code> внутри варианта для вторичного текста.</li>
        <li><code>x-ui::questionnaire-input</code> — однострочное поле; проп <code>type</code> (по умолчанию <code>text</code>); остальные атрибуты передаются в input. Textarea не поддерживается.</li>
        <li><code>x-ui::questionnaire-error</code> — сообщение об ошибке; задайте <code>message</code> для текста. Скрыто до ошибки валидации и имеет <code>role=&quot;alert&quot;</code>.</li>
        <li><code>x-ui::questionnaire-actions</code>, <code>x-ui::questionnaire-previous</code>, <code>questionnaire-next</code>, <code>questionnaire-skip</code>, <code>questionnaire-submit</code> — строка действий. Кнопки расширяют Button и принимают <code>variant</code> и <code>size</code>. Previous отключён на шаге 1; Next скрыт на последнем шаге; Submit показан на последнем шаге; Skip показан только для пропускаемых элементов.</li>
      </ul>
      <p class="mt-2">Enter в однострочном поле запускает следующее действие. Сочетания выбора работают, когда фокус не в текстовом поле. <code>finish()</code> валидирует текущий обязательный элемент, собирает ответы, скрывает вопросы и действия, устанавливает прогресс в "Completed" и генерирует событие отправки. Вызовите <code>Alpine.$data(root).reset()</code>, чтобы восстановить первый шаг и очистить все ответы, или слушайте отправку формы по умолчанию, которая предотвращается и вызывает <code>finish()</code>.</p>',
        ],
    ],
];
