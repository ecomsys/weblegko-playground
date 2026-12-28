<?php

return [
    'prose' => [
        'p1' => 'Pagination показывает ссылки на страницы под списком, таблицей или результатами поиска. Используйте его, когда содержимое разделено на страницы, чтобы пользователи могли перейти к конкретной странице или перелистать на предыдущую и следующую. Компонент состоит из обычных ссылок без JavaScript: приложение само определяет, какая страница активна и куда ведёт каждая ссылка.',
    ],
    'examples' => [
        'basic-pagination' => [
            'title' => 'Базовая пагинация',
            'description' => 'Поместите Pagination Content внутрь Pagination. Оберните каждую ссылку в Pagination Item и отметьте текущую страницу через is-active у Pagination Link.',
            'note' => 'Pagination отображает nav с aria-label="pagination". Активная ссылка получает aria-current="page" и data-active="true". Previous и Next — иконочные ссылки с aria-label; их текстовые метки скрыты на маленьких экранах.',
        ],
        'custom-labels-and-wider-links' => [
            'title' => 'Свои метки и более широкие ссылки',
            'description' => 'Previous и Next принимают проп text для изменения меток. Pagination Link по умолчанию — квадрат размера иконки; передайте size="default" (или любое значение, кроме icon), чтобы получить более широкую ссылку с горизонтальными отступами, или поместите текст в слот.',
            'note' => 'Метки Previous/Next скрыты ниже брейкпоинта sm для экономии места. Оба пропа сохраняют текст по умолчанию "Previous" и "Next".',
        ],
        'many-pages-and-current-page-styling' => [
            'title' => 'Много страниц и стилизация текущей',
            'description' => 'Комбинируйте многоточия по обе стороны видимого диапазона страниц. is-active — единственное визуальное состояние ссылки: оно добавляет границу и фон, а неактивные ссылки остаются прозрачными до наведения.',
            'note' => 'Чтобы сделать ссылку недоступной, не выводите её или используйте span вместо anchor. Pagination сам по себе ссылки не отключает: передавайте aria-disabled="true" и tabindex="-1", когда ссылку нужно пропустить.',
        ],
    ],
    'api' => [
        'x-ui::pagination' => [
            'description' => 'отображает центрированный навигационный landmark для ссылок на страницы.',
            'props' => [
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу nav.',
            ],
            'slots' => [
                'default' => 'Pagination Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::pagination-content</code> — flex-строка с gap, содержащая элементы (можно добавить собственные классы, например <code>flex-wrap</code>).</li>
        <li><code>x-ui::pagination-item</code> — обёртка элемента списка.</li>
        <li><code>x-ui::pagination-link</code> — anchor; пропы <code>href</code> (по умолчанию <code>#</code>), <code>is-active</code> (bool, добавляет <code>aria-current=&quot;page&quot;</code> и <code>data-active</code>) и <code>size</code> (<code>icon</code> по умолчанию даёт квадратную ссылку 2rem; любое другое значение использует горизонтальные отступы для более широких ссылок).</li>
        <li><code>x-ui::pagination-previous</code> — ссылка на предыдущую с chevron-left; пропы <code>href</code> и <code>text</code> (по умолчанию <code>Previous</code>, скрыт ниже <code>sm</code>); имеет <code>aria-label=&quot;Go to previous page&quot;</code>.</li>
        <li><code>x-ui::pagination-next</code> — ссылка на следующую с chevron-right; пропы <code>href</code> и <code>text</code> (по умолчанию <code>Next</code>); имеет <code>aria-label=&quot;Go to next page&quot;</code>.</li>
        <li><code>x-ui::pagination-ellipsis</code> — декоративная иконка more с меткой <code>sr-only</code>; не фокусируется.</li>
      </ul>
      <p class="mt-2">A11y и клавиатура: ссылки — нативные anchor и работают с Tab и Enter. У Pagination есть <code>role=&quot;navigation&quot;</code> и <code>aria-label=&quot;pagination&quot;</code>; Previous/Next добавляют собственные aria-label. Ограничения: нет встроенного состояния страницы, выборки данных или пропа отключённой ссылки; вычисляйте ссылки и <code>is-active</code> в шаблоне Blade. Чтобы отключить ссылку, задайте <code>aria-disabled=&quot;true&quot;</code> и <code>tabindex=&quot;-1&quot;</code> самостоятельно. Активная страница и стили hover/focus опираются на существующие токены button.</p>',
        ],
    ],
];
