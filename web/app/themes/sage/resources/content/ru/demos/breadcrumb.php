<?php

return [
    'prose' => [
        'p1' => 'Breadcrumb показывает путь от корня сайта до текущей страницы. Используйте его на внутренних страницах, чтобы пользователи понимали, где находятся, и могли вернуться в родительский раздел. JavaScript в нём нет: Breadcrumb List, Item, Link, Page и Separator — обычный семантический разметка со стилями Tailwind.',
    ],
    'examples' => [
        'basic-breadcrumb' => [
            'title' => 'Базовый breadcrumb',
            'description' => 'Поместите Breadcrumb List внутрь Breadcrumb, затем оберните каждую ссылку или метку в Breadcrumb Item. Разделяйте элементы Breadcrumb Separator и завершайте Breadcrumb Page для текущего расположения.',
            'note' => 'Breadcrumb отображает nav с aria-label="breadcrumb", список использует ol/li, а текущая страница имеет aria-current="page". Breadcrumb Ellipsis показывает иконку more с меткой для скринридера.',
        ],
        'icons-and-custom-separators' => [
            'title' => 'Иконки и собственные разделители',
            'description' => 'Breadcrumb Link и Breadcrumb Separator принимают содержимое слота. Поместите иконку внутрь ссылки для главной страницы и передайте собственный текст или иконку в Breadcrumb Separator, если стрелки не нужны.',
            'note' => 'Разделитель имеет aria-hidden. Разделитель по умолчанию — иконка chevron-right, поэтому слот нужен только для собственного разделителя.',
        ],
        'long-path-and-collapsing' => [
            'title' => 'Длинный путь и сворачивание',
            'description' => 'Breadcrumb List переносит длинные пути на следующую строку. Для узких раскладок заменяйте средние элементы на Breadcrumb Ellipsis или сокращайте метки, чтобы текущая страница оставалась видимой.',
            'note' => 'Список использует flex-wrap и wrap-break-word, поэтому длинные названия не вызывают горизонтальную прокрутку. Комбинируйте Breadcrumb Link с другими компонентами, например выпадающим меню, когда пользователь должен выбрать скрытого родителя.',
        ],
    ],
    'api' => [
        'x-ui::breadcrumb' => [
            'description' => 'отображает навигационный ориентир с путём к текущей странице.',
            'props' => [
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу nav.',
            ],
            'slots' => [
                'default' => 'Breadcrumb List.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::breadcrumb-list</code> — упорядоченный список с flex-wrap, отступами и приглушённым текстом.</li>
        <li><code>x-ui::breadcrumb-item</code> — обёртка li для одной ссылки, страницы или многоточия.</li>
        <li><code>x-ui::breadcrumb-link</code> — ссылка с пропом <code>href</code> (по умолчанию <code>#</code>); принимает иконки и другую разметку в слоте.</li>
        <li><code>x-ui::breadcrumb-page</code> — метка текущей страницы с <code>role=&quot;link&quot;</code>, <code>aria-disabled=&quot;true&quot;</code> и <code>aria-current=&quot;page&quot;</code>.</li>
        <li><code>x-ui::breadcrumb-separator</code> — <code>li</code> с <code>aria-hidden=&quot;true&quot;</code>; по умолчанию иконка chevron-right, или передайте собственное содержимое в слот.</li>
        <li><code>x-ui::breadcrumb-ellipsis</code> — иконка more-horizontal с меткой <code>sr-only</code>; декоративная, не интерактивная.</li>
      </ul>
      <p class="mt-2">A11y и клавиатура: ссылки — нативные anchor и следуют обычному порядку Tab. Сам Breadcrumb — это <code>nav</code> с <code>aria-label=&quot;breadcrumb&quot;</code>. Ограничения: Breadcrumb Link всегда отображает ссылку с <code>href</code>; чтобы показать текст без ссылки, используйте Breadcrumb Page или обычный span. Breadcrumb Ellipsis не является кнопкой: чтобы скрытые родители были доступны, поместите триггер выпадающего меню в элемент. Состояния JavaScript, событий и пропов, кроме <code>href</code> и HTML-атрибутов, нет.</p>',
        ],
    ],
];
