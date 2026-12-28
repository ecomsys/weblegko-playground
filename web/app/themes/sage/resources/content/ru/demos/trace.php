<?php

return [
    'prose' => [
        'p1' => 'Эта страница демонстрирует семейство компонентов trace. Первый пример сохраняет полный оригинальный showcase; второй показывает компактный вариант. Подробности о props, slots и ограничениях — в справочнике API.',
    ],
    'examples' => [
        'full-showcase' => [
            'title' => 'Полный showcase',
            'description' => 'Оригинальная демонстрация всех вариантов, размеров и состояний этого компонента.',
            'note' => 'Сохранено без изменений. Используйте как справочник по композиции.',
        ],
        'compact-variant' => [
            'title' => 'Компактный вариант',
            'description' => 'Меньшая подборка того же компонента для плотных макетов.',
            'note' => 'Props и slots идентичны полному showcase.',
        ],
    ],
    'api' => [
        'x-ui::trace' => [
            'description' => 'трассировка шагов агента/инструмента со статусами и сворачиваемыми деталями.',
            'props' => [
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'slots' => [
                'default' => 'Trace Line и Trace Collapsible.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::trace-line</code> — проп <code>status</code>: running, pending, error или null. Содержит Trace Icon, Trace Title и Trace Description.</li>
        <li><code>x-ui::trace-icon</code>, <code>x-ui::trace-title</code>, <code>x-ui::trace-description</code> — обёртки макета.</li>
        <li><code>x-ui::trace-collapsible</code> — проп <code>open</code> (bool). Содержит Trigger и Content.</li>
        <li><code>x-ui::trace-collapsible-trigger</code> и <code>x-ui::trace-collapsible-content</code> — обёртки для сворачиваемых деталей.</li>
      </ul>
      <p class="mt-2">A11y: триггер Trace Collapsible — настоящая кнопка с aria-expanded и кольцом фокуса; содержимое переключается через x-show. Цвета статусов должны сопровождаться текстом или иконками. Клавиатурного поведения, кроме встроенных элементов, у компонента нет.</p>
      <p class="mt-2">Ограничения: нет автоматических переходов статуса или тайминга; приложение обновляет статус и описание. Trace имеет встроенный макет и не порталится.</p>',
        ],
    ],
];
