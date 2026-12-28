<?php

return [
    'prose' => [
        'p1' => 'Sonner показывает короткие toast-уведомления в углу окна просмотра. Отрендерите один контейнер Sonner в макете и вызывайте toast() из Alpine или любого скрипта. Новые toast добавляются в начало списка; каждый хранит собственный таймер и может быть закрыт вручную.',
        'h21' => 'Концепции',
        'h31' => 'Sonner',
        'p2' => 'Компонент, который отображает фиксированный контейнер уведомлений.',
        'h32' => 'Toast',
        'p3' => 'Одно уведомление, созданное toast(). У него собственный таймер и состояние.',
        'h22' => 'Использование',
        'p4' => 'Вызывайте <code>toast(message, options)</code> из выражений Alpine или обычного JavaScript. Сокращённые помощники задают тип: <code>toast.success</code>, <code>toast.error</code>, <code>toast.warning</code>, <code>toast.info</code>, <code>toast.loading</code>.',
        'p5' => 'Опции: <code>id</code> (обновить существующий toast), <code>description</code>, <code>type</code> или <code>variant</code>, <code>duration</code> (мс; 0 оставляет открытым), <code>action</code> (<code>{ label, onClick }</code>).',
        'p6' => 'Закройте один toast с помощью <code>toast.dismiss(id)</code>. Закройте все с помощью <code>toast.dismiss()</code>. Загрузочные toast никогда не исчезают автоматически.',
    ],
    'examples' => [
        'toast-types' => [
            'title' => 'Типы toast',
            'description' => 'Каждая кнопка добавляет один toast. Типы задают иконку и цвет.',
            'note' => 'Нажимайте кнопки по одной, чтобы собрать список. Toast появляются сверху, а старые сдвигаются вниз.',
        ],
        'description-and-action' => [
            'title' => 'Описание и действие',
            'description' => 'Toast может содержать описание и кнопку действия. Установите duration в 0, чтобы он оставался открытым до закрытия.',
            'note' => 'Обновление toast по id заменяет его содержимое и перезапускает таймер. Загрузочные toast никогда не исчезают автоматически.',
        ],
    ],
    'api' => [
        'x-ui::sonner' => [
            'description' => 'фиксированный контейнер toast, управляемый помощником toast().',
            'props' => [
                'position' => 'top-left, top-center, top-right, bottom-left, bottom-center или bottom-right.',
                'duration' => 'Время автоисчезновения по умолчанию в миллисекундах. 0 оставляет toast открытыми; загрузочные toast никогда не исчезают автоматически.',
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'notes' => '<p class="font-medium text-foreground">JavaScript API</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>toast(message, options)</code> — показывает toast и возвращает его id. Доступен глобально как <code>window.toast</code> и как Alpine magic <code>$toast</code>.</li>
        <li><code>toast.success / error / warning / info / loading(message, options)</code> — сокращённые помощники, задающие тип и иконку.</li>
        <li><code>toast.dismiss(id?)</code> — закрывает один toast по id или все toast при вызове без аргумента.</li>
      </ul>
      <p class="mt-2">Каждый toast — элемент с <code>role=&quot;status&quot;</code> и <code>aria-live=&quot;polite&quot;</code>. Контейнер — <code>pointer-events-none fixed z-[100]</code>; отдельные toast снова включают pointer events. Таймеры очищаются при закрытии и при уничтожении компонента.</p>
      <p class="mt-2">Иконки типов: success использует Check (зелёный), error — CircleX (красный), warning — TriangleAlert (жёлтый), info — Info (синий). По умолчанию иконки нет. Loading использует spinner.</p>',
        ],
    ],
];
