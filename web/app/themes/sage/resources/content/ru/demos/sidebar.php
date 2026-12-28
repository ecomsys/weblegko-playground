<?php

return [
    'prose' => [
        'p1' => 'Sidebar — сворачиваемая панель навигации приложения. Оберните sidebar и содержимое страницы в Sidebar Provider, затем поместите Sidebar слева или справа и Sidebar Inset вокруг основной области. Поддерживает сворачивание только до иконок, плавающий и встроенный варианты, подменю, бейджи, скелетоны, сочетание клавиш Ctrl/Cmd+B, сохранение в cookie и мобильный offcanvas-режим с overlay, ловушкой фокуса и блокировкой прокрутки body.',
    ],
    'examples' => [
        'basic-collapsible-sidebar' => [
            'title' => 'Базовый сворачиваемый sidebar',
            'description' => 'Оберните Sidebar и Sidebar Inset в Sidebar Provider. Sidebar Header, Sidebar Content и Sidebar Footer сохраняют свои слоты внутри панели. Ссылки Sidebar Menu Button используют проп active для текущей страницы; Sidebar Rail и Sidebar Trigger переключают sidebar.',
            'note' => 'Демо устанавливает persist="false", чтобы не записывать cookie sidebar_state. Обёртка фиксирует высоту и делает контейнер sidebar абсолютным для превью; в реальном макете провайдер использует min-h-svh.',
        ],
        'floating-sidebar-on-the-right-with-menu-states' => [
            'title' => 'Плавающий sidebar справа с состояниями меню',
            'description' => 'Sidebar принимает side="right", variant="floating" и collapsible="offcanvas". Sidebar Menu Button поддерживает размеры sm, default и lg, варианты default и outline, active, disabled и tooltip (отображается как нативный атрибут title). Sidebar Menu Action с show-on-hover появляется при наведении и фокусе.',
            'note' => 'Sidebar Menu Sub, Sidebar Menu Sub Item и Sidebar Menu Sub Button строят вложенную навигацию. Sidebar Separator принимает orientation horizontal или vertical.',
        ],
        'inset-variant-search-and-collapsed-initial-state' => [
            'title' => 'Встроенный вариант, поиск и начальное свёрнутое состояние',
            'description' => 'Используйте variant="inset" для встроенного фона страницы. Передайте :open="false" в Sidebar Provider, чтобы начать свёрнутым; при collapsible="icon" остаются только иконки, пока триггер не развернёт sidebar. Sidebar Input размещает поле поиска внутри группы.',
            'note' => 'Пропы Sidebar Provider: open (начальное состояние), shortcut (буква клавиатурного сочетания, по умолчанию b с Ctrl/Cmd) и persist (cookie sidebar_state, по умолчанию true). Демо отключает сохранение.',
        ],
    ],
    'api' => [
        'x-ui::sidebar' => [
            'description' => 'отображает сворачиваемую панель навигации; оберните её в Sidebar Provider, а страницу — в Sidebar Inset.',
            'props' => [
                'side' => 'left или right. Задаёт край панели и позицию rail.',
                'variant' => 'sidebar, floating или inset. Управляет фоном панели, границей и отступами.',
                'collapsible' => 'offcanvas, icon или none. icon скрывает метки и оставляет иконки при сворачивании; none отключает сворачивание.',
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'slots' => [
                'default' => 'Sidebar Header, Sidebar Content, Sidebar Footer и необязательный Sidebar Rail.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::sidebar-provider</code> — обёртка состояния; пропы <code>open</code> (bool|null, начальное состояние), <code>shortcut</code> (string, по умолчанию <code>b</code>, переключает через Ctrl/Cmd+буква), <code>persist</code> (bool, по умолчанию true; записывает cookie <code>sidebar_state</code> на 7 дней). Предоставляет состояние <code>uiSidebar</code> всем потомкам.</li>
        <li><code>x-ui::sidebar</code> — панель; пропы <code>side</code>, <code>variant</code>, <code>collapsible</code>. Атрибуты корня отражают состояние: <code>data-state=&quot;expanded|collapsed&quot;</code>, <code>data-mobile-open</code>, <code>data-side</code>, <code>data-variant</code>, <code>data-collapsible</code>.</li>
        <li><code>x-ui::sidebar-trigger</code> — кнопка переключения с иконкой панели и <code>sr-only</code> меткой; проп <code>disabled</code>.</li>
        <li><code>x-ui::sidebar-rail</code> — область клика по краю для переключения sidebar; скрыта на мобильных, <code>tabindex=&quot;-1&quot;</code>.</li>
        <li><code>x-ui::sidebar-inset</code> — обёртка <code>main</code> для области страницы рядом с sidebar.</li>
        <li><code>x-ui::sidebar-header</code>, <code>x-ui::sidebar-footer</code>, <code>x-ui::sidebar-content</code> — области макета; content прокручивается вертикально без видимой полосы прокрутки.</li>
        <li><code>x-ui::sidebar-group</code> — относительная группа; <code>x-ui::sidebar-group-label</code> заголовок; <code>x-ui::sidebar-group-action</code> кнопка в углу группы; <code>x-ui::sidebar-group-content</code> обёртка.</li>
        <li><code>x-ui::sidebar-menu</code> / <code>x-ui::sidebar-menu-item</code> — список и элемент (<code>li</code>).</li>
        <li><code>x-ui::sidebar-menu-button</code> — кнопка или ссылка (когда задан <code>href</code>); пропы <code>href</code>, <code>active</code>, <code>variant</code> (<code>default</code>, <code>outline</code>), <code>size</code> (<code>default</code>, <code>sm</code>, <code>lg</code>), <code>tooltip</code> (задаёт нативный атрибут <code>title</code>), <code>disabled</code>.</li>
        <li><code>x-ui::sidebar-menu-action</code> — кнопка в углу; проп <code>show-on-hover</code> (bool, скрыта до наведения/фокуса на десктопе). <code>x-ui::sidebar-menu-badge</code> — бейдж, выровненный по правому краю. <code>x-ui::sidebar-menu-skeleton</code> — placeholder загрузки; проп <code>show-icon</code>.</li>
        <li><code>x-ui::sidebar-menu-sub</code>, <code>x-ui::sidebar-menu-sub-item</code>, <code>x-ui::sidebar-menu-sub-button</code> — вложенное подменю; пропы sub button: <code>href</code>, <code>active</code>, <code>size</code> (<code>md</code> по умолчанию, <code>sm</code>).</li>
        <li><code>x-ui::sidebar-input</code> — HTML input со стилями sidebar. <code>x-ui::sidebar-separator</code> — проп <code>orientation</code> (<code>horizontal</code> по умолчанию, <code>vertical</code>).</li>
      </ul>
      <p class="mt-2">A11y и клавиатура: триггер — нативная кнопка, кнопки меню используют <code>active</code> для <code>data-active</code> и ссылки/кнопки для навигации. Ctrl/Cmd+B переключает sidebar на десктопе и мобильных. На мобильных (ниже брейкпоинта <code>md</code>) sidebar открывается как offcanvas-панель с overlay: прокрутка body блокируется, фокус переходит в панель, Tab циклически перемещается внутри неё, Escape закрывает и фокус возвращается к предыдущему элементу. Этим состоянием управляет обёртка провайдера, а не панель Sidebar.</p>
      <p class="mt-2">Ограничения: Sidebar — компонент макета, а не плавающее меню. Его мобильный overlay имеет <code>position: fixed</code> внутри разметки sidebar и не порталится; компонент управляет блокировкой прокрутки body для мобильного открытого состояния. Пользовательских событий для состояния open нет; используйте начальный проп <code>open</code> и сохранение в cookie или управляйте состоянием вокруг него. Проп <code>tooltip</code> отображает нативный атрибут <code>title</code>, а не компонент Tooltip. Режим свёрнутых иконок требует иконок внутри кнопок. При встраивании в страницу демо нужна обёртка с размером; в приложении корень провайдера использует <code>min-h-svh</code>.</p>',
        ],
    ],
];
