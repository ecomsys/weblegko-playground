<?php

return [
    'prose' => [
        'p1' => 'Menubar — горизонтальная полоса меню, как в меню рабочего стола. Каждое меню открывается под своим триггером и поддерживает элементы, сочетания, чекбоксы, радиогруппы и подменю. Пользователи могут переключаться между меню кликом или клавиатурой.',
    ],
    'examples' => [
        'application-menubar' => [
            'title' => 'Menubar приложения',
            'description' => 'Поместите несколько блоков Menubar Menu внутрь Menubar. Каждое меню содержит триггер и содержимое. Пока меню открыто, перемещение указателя к другому меню переключает его, а ArrowLeft или ArrowRight перемещают между триггерами. Подменю открывается справа от своего триггера при наведении или через ArrowRight. Элементы чекбоксов и радио сохраняют собственное состояние.',
            'note' => 'У триггеров есть <code>role=&quot;menuitem&quot;</code>, <code>aria-haspopup=&quot;menu&quot;</code> и <code>aria-expanded</code>; у меню — <code>role=&quot;menu&quot;</code>. Выбор элемента генерирует <code>ui-menubar-select</code> со значением элемента; этот превью показывает последнее выбранное значение.',
        ],
        'submenus-and-pointer-transitions' => [
            'title' => 'Подменю и переходы указателя',
            'description' => 'Два подменю расположены рядом в меню File. Подменю открывается после короткой задержки при наведении, остаётся открытым, пока указатель пересекает зазор к его панели или двигается по диагонали, и закрывается после короткой задержки, когда указатель переходит к другому элементу или подменю. Одновременно открыто только одно подменю.',
            'note' => 'Зазор между меню и подменю перекрывается невидимой полосой, а задержка закрытия покрывает диагональное движение. Клик по триггеру подменю переключает его на сенсорных устройствах; наведение открывает на десктопе. Escape, Arrow Left или клик снаружи закрывают подменю или меню.',
        ],
        'align-end' => [
            'title' => 'Выравнивание end',
            'description' => 'Добавьте w-full и justify-between к Menubar, чтобы распределить меню по полосе. Установите align в end у Menubar Content, чтобы меню у правого края открывалось влево и оставалось внутри viewport. Отключённые элементы приглушены и пропускаются клавиатурой.',
        ],
    ],
    'api' => [
        'x-ui::menubar' => [
            'description' => 'отображает горизонтальную полосу меню с поддержкой клавиатуры, наведения и подменю.',
            'props' => [
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'events' => [
                'ui-menubar-select' => 'Генерируется при выборе элемента, элемента чекбокса или элемента радио.',
            ],
            'slots' => [
                'default' => 'Блоки Menubar Menu.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::menubar-menu</code> — обёртка для одного триггера и его содержимого.</li>
        <li><code>x-ui::menubar-trigger</code> — кнопка, открывающая меню; имеет <code>role=&quot;menuitem&quot;</code>, <code>aria-haspopup=&quot;menu&quot;</code>, <code>aria-expanded</code> и <code>data-state</code>.</li>
        <li><code>x-ui::menubar-content</code> — панель меню под триггером; проп <code>align</code> (<code>start</code> по умолчанию, <code>end</code>). Имеет <code>role=&quot;menu&quot;</code> и <code>min-width</code> 10rem. Добавляйте класс ширины вроде <code>w-48</code>.</li>
        <li><code>x-ui::menubar-item</code> — элемент меню; пропы <code>variant</code> (<code>default</code>, <code>destructive</code>), <code>disabled</code>, <code>inset</code> и <code>value</code>. Имеет <code>role=&quot;menuitem&quot;</code>, <code>data-value</code> и <code>data-variant</code>. Если <code>value</code> опущен, используется обрезанный текст слота; задавайте <code>value</code>, когда слот содержит сочетание или иконку.</li>
        <li><code>x-ui::menubar-checkbox-item</code> — переключаемый элемент с отметкой; пропы <code>checked</code>, <code>disabled</code>, <code>inset</code>, <code>value</code>. Имеет <code>role=&quot;menuitemcheckbox&quot;</code> и <code>aria-checked</code>; генерирует <code>ui-menubar-select</code> с <code>value</code> и <code>checked</code>.</li>
        <li><code>x-ui::menubar-radio-group</code> — обёртка <code>role=&quot;group&quot;</code> с пропом <code>value</code> для выбранного радио-элемента.</li>
        <li><code>x-ui::menubar-radio-item</code> — радио-элемент; пропы <code>value</code> (обязательно), <code>disabled</code>, <code>inset</code>. Имеет <code>role=&quot;menuitemradio&quot;</code> и <code>aria-checked</code>; генерирует <code>ui-menubar-select</code> с <code>value</code>.</li>
        <li><code>x-ui::menubar-label</code>, <code>x-ui::menubar-separator</code>, <code>x-ui::menubar-shortcut</code> — заголовок (проп <code>inset</code>), разделитель и подсказка сочетания, выровненная по правому краю.</li>
        <li><code>x-ui::menubar-sub</code>, <code>x-ui::menubar-sub-trigger</code> (пропы <code>inset</code>, <code>disabled</code>), <code>x-ui::menubar-sub-content</code> — подменю, открывающееся справа от своего триггера. Короткая задержка при наведении открывает его, короткая задержка закрытия сохраняет доступность при диагональном движении указателя, а невидимый мост перекрывает зазор к панели.</li>
      </ul>
      <p class="mt-2">Поведение: триггер открывает меню по клику, ArrowDown, Enter или Space (ArrowUp открывает и фокусирует последний элемент). Пока меню открыто, перемещение указателя к другому меню переключает его. На сфокусированном триггере ArrowLeft и ArrowRight перемещают между триггерами и переключают открытое меню; Home и End переходят к первому и последнему триггеру; Escape закрывает меню. Внутри меню ArrowDown и ArrowUp циклически перемещаются по включённым элементам, Home и End переходят к первому и последнему, Enter или Space активируют сфокусированный элемент, Escape закрывает меню и возвращает фокус к его триггеру, Tab закрывает его, а клик снаружи закрывает. Выбор элемента закрывает меню и возвращает фокус к триггеру. Отключённые элементы пропускаются. Подменю открываются при наведении (задержка 90 мс), клике, ArrowRight, Enter или Space и фокусируют первый элемент; мост наведения и задержка закрытия 240 мс предотвращают преждевременное закрытие, когда указатель пересекает зазор или двигается по диагонали. Только одно подменю остаётся открытым на меню, а переход к другому элементу или переключение меню закрывает предыдущее подменю. На сенсорных устройствах тап открывает подменю, а второй тап закрывает. ArrowLeft или Escape в подменю закрывают его и возвращают фокус к триггеру. Наведение на элемент перемещает фокус к нему в открытом меню. Меню и подменю не телепортируются и могут быть обрезаны родителем с <code>overflow: hidden</code>; подменю открывается справа, поэтому оставляйте место с этой стороны.</p>',
        ],
    ],
];
