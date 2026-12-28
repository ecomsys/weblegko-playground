<?php

return [
    'prose' => [
        'p1' => 'Message Scroller управляет прокручиваемым viewport чата с кнопками перехода, автоследованием и программной прокруткой. Используйте для транскриптов и живых потоков. Это набор компонентов, управляемых состоянием Alpine uiMessageScroller.',
    ],
    'examples' => [
        'full-showcase' => [
            'title' => 'Полный showcase',
            'description' => 'Оригинальная демонстрация с длинным разговором, кнопками начала/конца и программными переходами.',
            'note' => 'Сохранено без изменений.',
        ],
        'compact-variant' => [
            'title' => 'Компактный вариант',
            'description' => 'Короткий транскрипт с одной кнопкой перехода.',
            'note' => 'Props и slots идентичны.',
        ],
    ],
    'api' => [
        'x-ui::message-scroller' => [
            'description' => 'прокручиваемый viewport транскрипта с элементами управления переходом и автоследованием.',
            'props' => [
                'autoScroll' => 'Передаётся в опции Message Scroller Provider; следует за новым содержимым, пока пользователь находится на живом краю.',
                'defaultScrollPosition' => 'start, end или last-anchor.',
                'class' => 'Объединяется с корневыми классами.',
            ],
            'events' => [
                'ui-message-scroller-scroll' => 'Генерируется при прокрутке со значениями start и end типа boolean.',
                'ui-message-scroller-jump' => 'Генерируется scrollToMessage с messageId.',
            ],
            'slots' => [
                'default' => 'Viewport, content, items и buttons.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::message-scroller-provider</code> — обёртка, предоставляющая состояние Alpine <code>uiMessageScroller</code>; принимает <code>class</code>.</li>
        <li><code>x-ui::message-scroller</code> — корень с <code>data-slot=&quot;message-scroller&quot;</code> и overflow hidden.</li>
        <li><code>x-ui::message-scroller-viewport</code> — контейнер прокрутки; <code>x-ref=&quot;viewport&quot;</code> и <code>x-on:scroll</code>.</li>
        <li><code>x-ui::message-scroller-content</code> и <code>x-ui::message-scroller-item</code> — пропы <code>message-id</code> и <code>scroll-anchor</code>.</li>
        <li><code>x-ui::message-scroller-button</code> — проп <code>direction</code> start или end; вызывает scrollToStart/scrollToEnd.</li>
      </ul>
      <p class="mt-2">Методы: scrollToStart, scrollToEnd, scrollToMessage(id). Состояние: canScrollStart, canScrollEnd, following.</p>
      <p class="mt-2">A11y: viewport — контейнер прокрутки; кнопки перехода — настоящие кнопки. Автоследование прокручивает только тогда, когда пользователь находится на живом краю, поэтому ручное чтение не прерывается. Live region для новых сообщений нет; добавьте, если нужно.</p>
      <p class="mt-2">Ограничения: только на клиенте; MutationObserver следит за изменениями DOM. Позиции прокрутки не сохраняются. Очень большие транскрипты могут сделать MutationObserver дорогим. Компонент встроенный, не порталится.</p>',
        ],
    ],
];
