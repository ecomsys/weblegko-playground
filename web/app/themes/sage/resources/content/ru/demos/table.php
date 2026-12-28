<?php

return [
    'prose' => [
        'p1' => 'Table отображает адаптивную таблицу с контейнером горизонтальной прокрутки, подписью, шапкой, телом и футером. Используйте её для структурированных данных, таких как счета, пользователи или настройки. Это обычная разметка без JavaScript; сортировку, фильтрацию и пагинацию строит страница с помощью Alpine или серверного рендера.',
    ],
    'examples' => [
        'basic-table' => [
            'title' => 'Базовая таблица',
            'description' => 'Соберите Table из Table Header, Table Body, Table Footer, Table Row, Table Head и Table Cell. Корневой контейнер прокручивается горизонтально, когда таблица шире родителя.',
            'note' => 'У таблицы подпись снизу и строки с hover. Ячейки Table Head выглядят как шапка; фиксированной шапки при прокрутке нет.',
        ],
        'wide-table-and-caption' => [
            'title' => 'Широкая таблица и подпись',
            'description' => 'Используйте утилиты классов у Table Head и Table Cell для ширины и выравнивания. Внешний контейнер имеет overflow-x-auto, поэтому широкие таблицы прокручиваются, а не ломают страницу. Table Caption по умолчанию размещается под таблицей.',
            'note' => 'У Table нет встроенной сортировки, выделения или пагинации. Добавляйте чекбоксы или кнопки внутрь ячеек и управляйте состоянием строк через aria-selected или data-state у Table Row.',
        ],
    ],
    'api' => [
        'x-ui::table' => [
            'description' => 'семантическая таблица с контейнером горизонтальной прокрутки.',
            'props' => [
                'class' => 'Объединяется с классами таблицы; используйте для ширины, выравнивания или отступов.',
                'any attributes' => 'Передаётся элементу table, а не контейнеру прокрутки.',
            ],
            'slots' => [
                'default' => 'Table Caption, Table Header, Table Body и Table Footer.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты (собственных пропов нет; принимают class и HTML-атрибуты)</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::table-container</code> отображается Table вокруг таблицы с <code>relative w-full overflow-x-auto</code>; отдельный компонент не экспортируется.</li>
        <li><code>x-ui::table-header</code> (<code>thead</code>) добавляет <code>[&_tr]:border-b</code>.</li>
        <li><code>x-ui::table-body</code> (<code>tbody</code>) убирает границу у последней строки.</li>
        <li><code>x-ui::table-footer</code> (<code>tfoot</code>) добавляет верхнюю границу, приглушённый фон и отключает границу последней строки.</li>
        <li><code>x-ui::table-row</code> (<code>tr</code>) имеет нижнюю границу, фон при наведении и <code>data-[state=selected]:bg-muted</code>.</li>
        <li><code>x-ui::table-head</code> (<code>th</code>) выровнен по левому краю, без переноса, <code>h-10 px-2 font-medium</code>, с уменьшенным правым отступом, когда содержит чекбокс.</li>
        <li><code>x-ui::table-cell</code> (<code>td</code>) имеет <code>p-2 align-middle whitespace-nowrap</code>, с уменьшенным правым отступом для ячеек с чекбоксом.</li>
        <li><code>x-ui::table-caption</code> размещается под таблицей с <code>mt-4 text-sm text-muted-foreground</code>.</li>
      </ul>
      <p class="mt-2">A11y: используйте <code>caption</code> (Table Caption) или <code>aria-labelledby</code>, чтобы назвать таблицу. Держите ячейки шапки как <code>th</code>, а ячейки данных как <code>td</code>; не заменяйте их div. Для сортируемых колонок поместите настоящую кнопку внутрь Table Head и обновляйте <code>aria-sort</code> на ячейке шапки. У Table Row нет встроенного состояния выделения; задавайте <code>data-state=&quot;selected&quot;</code> и <code>aria-selected</code>, когда строка выбираема.</p>
      <p class="mt-2">Ограничения: нет встроенной фиксированной шапки, закреплённых колонок, выделения строк, сортировки или пагинации. Контейнер горизонтальной прокрутки может обрезать кольца фокуса у краёв; при необходимости добавляйте отступы на таблицу или контейнер. Table — семантическая inline-разметка, а не плавающая панель, и не порталится. Очень широкие таблицы должны иметь короткие заголовки или сокращённые метки.</p>',
        ],
    ],
];
