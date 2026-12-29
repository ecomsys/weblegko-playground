<?php

return [
    'prose' => [
        'p1' => 'Checkbox — нативный чекбокс со стилизованным боксом. Он поддерживает состояния checked, unchecked и indeterminate, состояние disabled, группы, отправку формы и привязку Alpine. Изменения состояния генерируют событие <code>ui-checkbox-change</code>.',
    ],
    'examples' => [
        'states' => [
            'title' => 'Состояния',
            'description' => 'Unchecked, checked, indeterminate и disabled (unchecked, checked и indeterminate). Состояние indeterminate показывает иконку минуса и используется, когда выбрана только часть элементов группы. Checked и indeterminate боксы используют основной цвет в светлой и тёмной темах; при focus-visible показывается кольцо.',
            'note' => 'Передавайте <code>:indeterminate=&quot;true&quot;</code> для начального смешанного состояния. Клик по indeterminate чекбоксу сбрасывает смешанное состояние и отмечает его.',
        ],
        'checkbox-group-with-select-all' => [
            'title' => 'Группа чекбоксов с выбором всех',
            'description' => 'Живая группа каналов уведомлений. Первый чекбокс выбирает или снимает выбор со всех каналов и показывает состояние indeterminate, пока выбраны только некоторые каналы.',
            'note' => 'Состояние группы живёт в одной области Alpine: <code>x-bind:checked</code> управляет каждым чекбоксом, а <code>x-effect</code> задаёт нативное свойство <code>indeterminate</code> чекбокса «Выбрать все». Собственный JavaScript не нужен.',
        ],
        'reaction-on-change' => [
            'title' => 'Реакция на изменение',
            'description' => 'Слушайте ui-checkbox-change, чтобы обновить собственное состояние, включить кнопку или отправить запрос. В detail события есть булевы checked и indeterminate.',
        ],
        'with-field-label-and-description' => [
            'title' => 'С Field, Label и описанием',
            'description' => 'Используйте Field с горизонтальной ориентацией для чекбоксов, которым нужны заголовок и более длинное описание. Field Title и Field Description остаются выровненными с боксом.',
        ],
        'form-value-and-custom-class' => [
            'title' => 'Значение формы и собственный класс',
            'description' => 'Checkbox отправляет своё значение с обычной формой, когда отмечен. Передавайте классы для изменения стиля бокса; класс применяется к визуальному боксу, а не к нативному input.',
        ],
    ],
    'api' => [
        'x-ui::checkbox' => [
            'description' => 'отображает скрытый нативный чекбокс со стилизованным боксом и иконкой-индикатором.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'id' => 'Id нативного input; связывайте метку через for.',
                'name' => 'Имя поля формы.',
                'value' => 'Значение, отправляемое при отмеченном чекбоксе.',
                'checked' => 'Начальное состояние checked.',
                'indeterminate' => 'Начальное смешанное состояние. Показывает иконку минуса.',
                'disabled' => 'Отключает чекбокс.',
            ],
            'events' => [
                'ui-checkbox-change' => 'Генерируется при изменении пользователем. Всплывает.',
            ],
            'notes' => 'Остальные атрибуты передаются нативному input (<code>required</code>, <code>aria-label</code>, <code>x-model</code>, <code>x-on:change</code>, <code>x-bind:checked</code>, <code>x-effect</code>), кроме <code>class</code>, который применяется к визуальному боксу. Нативные события <code>change</code> всплывают. <code>data-state</code> визуального бокса — <code>checked</code>, <code>unchecked</code> или <code>indeterminate</code>. Используйте <code>x-effect=&quot;$el.indeterminate = ...&quot;</code> для управления смешанным состоянием из группы. Визуальный бокс 1rem; вариантов размера нет.',
        ],
    ],
];
