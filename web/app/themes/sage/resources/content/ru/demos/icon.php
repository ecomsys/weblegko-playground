<?php

return [
    'prose' => [
        'p1' => 'Icon отображает любой SVG из Lucide на сервере через <code>x-ui::icon</code>. Передавайте имя Lucide в kebab-case; компонент автоматически добавляет префикс <code>lucide-</code>. Полный каталог предоставляет <code>mallardduck/blade-lucide-icons</code>; с диска читается и выводится как inline SVG только запрошенный SVG.',
    ],
    'examples' => [
        'search-the-lucide-catalog' => [
            'title' => 'Поиск по каталогу Lucide',
            'description' => 'Введите часть имени иконки и отправьте форму. Страница отображает до 96 совпадающих иконок; полный каталог не отправляется в браузер одним блоком SVG. Нажмите имя иконки, чтобы открыть её в панели предпросмотра.',
            'note' => 'Размер каталога определяется по SVG-файлам, установленным Composer, а не по вручную написанному списку.',
        ],
        'preview-and-copy' => [
            'title' => 'Предпросмотр и копирование',
            'description' => 'Выбранная иконка отображается один раз в увеличенном размере. Используйте кнопки, чтобы скопировать её имя или вызов Blade. Предпросмотр обновляется через параметр preview.',
            'note' => 'Копирование использует Clipboard API браузера; если он недоступен, выделите текст вручную.',
        ],
        'sizes' => [
            'title' => 'Размеры',
            'description' => 'Размер задаётся утилитами размера Tailwind. viewBox SVG остаётся 24 на 24, поэтому иконка остаётся чёткой в любом размере.',
            'note' => 'Предпочитайте size-* классам width и height для согласованных квадратных иконок.',
        ],
        'stroke-width-and-colour' => [
            'title' => 'Толщина штриха и цвет',
            'description' => 'stroke-width передаётся как атрибут SVG. Цвет приходит из currentColor, поэтому утилиты text-* меняют цвет иконки.',
            'note' => 'stroke-width принимает обычные значения Lucide, такие как 1, 1.5, 2 и 2.5.',
        ],
        'accessibility' => [
            'title' => 'Доступность',
            'description' => 'Декоративные иконки по умолчанию получают aria-hidden="true". Добавьте aria-label для значимых иконок, а title — для элемента доступного имени.',
            'note' => 'Когда присутствует aria-label, aria-hidden становится false.',
        ],
        'unknown-icon' => [
            'title' => 'Неизвестная иконка',
            'description' => 'Неизвестное имя не вызывает фатальную ошибку. В режиме отладки выводится короткий HTML-комментарий; в production ничего не отображается.',
            'note' => 'Не подставляйте случайную иконку вместо неизвестной.',
        ],
    ],
    'api' => [
        'x-ui::icon' => [
            'description' => 'встроенный inline SVG из каталога Lucide, отображаемый на сервере.',
            'props' => [
                'name' => 'Имя иконки Lucide в kebab-case, с префиксом lucide- или без него.',
                'class' => 'Объединяется с корневыми классами.',
                'size' => 'Добавляет size-{value} к списку классов.',
                'stroke-width' => 'Передаётся атрибуту stroke-width SVG.',
                'aria-label' => 'Делает иконку доступной для вспомогательных технологий.',
                'aria-hidden' => 'По умолчанию true, если не присутствуют aria-label или title.',
                'title' => 'Создаёт элемент title и доступное имя.',
                'any attributes' => 'Передаётся элементу SVG, включая data-*.',
            ],
            'notes' => '<p>Icon отображает inline <code>&lt;svg&gt;</code> с <code>xmlns</code>, <code>viewBox=&quot;0 0 24 24&quot;</code>, <code>fill=&quot;none&quot;</code>, <code>stroke=&quot;currentColor&quot;</code>, <code>stroke-width=&quot;2&quot;</code>, <code>stroke-linecap=&quot;round&quot;</code> и <code>stroke-linejoin=&quot;round&quot;</code>. Корневой SVG не добавляет <code>data-slot</code>; компоненты, которым нужен слот, например Spinner, задают его сами.</p>
      <p class="mt-2">Каталог: имена иконок берутся из SVG-файлов, установленных <code>mallardduck/blade-lucide-icons</code>. В production выполните <code>wp acorn icons:cache</code>, чтобы собрать манифест и избежать сканирования каталога. Каталог не поставляется в JavaScript-бандле.</p>
      <p class="mt-2">Ошибки: неизвестные имена не выбрасывают исключение. В режиме отладки выводится короткий HTML-комментарий; в production вывод пуст. Запасная случайная иконка не используется.</p>',
        ],
    ],
];
