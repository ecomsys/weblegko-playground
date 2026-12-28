<?php

return [
    'prose' => [
        'p1' => 'Progress показывает, сколько задачи или квоты выполнено, в виде горизонтальной полосы. Используйте его для загрузок, шагов онбординга, заполненности профиля и использования хранилища. Передавайте <code>value</code> и при необходимости <code>max</code>; компонент ограничивает заполненную часть от 0 до 100% и предоставляет семантику progressbar для вспомогательных технологий. Компонент рендерится на сервере и включает небольшой Alpine-компонент <code>uiProgress</code> для обновления значения на клиенте без полного перерендера.',
    ],
    'examples' => [
        'interactive-playground' => [
            'title' => 'Интерактивная площадка',
            'description' => 'Попробуйте все элементы управления, чтобы увидеть, как полоса, слайдер, числовое поле и кнопки остаются синхронизированными. Быстрые кнопки переходят к фиксированным процентам, слайдер меняет значение указателем или клавиатурой, числовое поле принимает значения от 0 до 100, Increase и Decrease меняют значение на 10, а Reset возвращает начальное значение 25.',
            'note' => 'Полоса обновляется через Alpine-компонент библиотеки <code>uiProgress</code>: демо отправляет <code>ui-progress-set</code> с <code>detail.value</code> на progressbar. Слайдер использует <code>ui-slider-set</code> и отправляет <code>ui-slider-change</code> обратно, когда пользователь его двигает. Все значения ограничиваются до 0–100; числовое поле и кнопки отражают ограничённое значение.',
        ],
        'progress-states' => [
            'title' => 'Состояния Progress',
            'description' => 'Покажите один и тот же компонент на разных стадиях задачи: Empty (0%), In Progress (25%), Halfway (50%), Almost Complete (90%) и Complete (100%). Держите метку и процент вне полосы.',
            'note' => 'При 0% индикатор полностью сдвинут за пределы дорожки; при 100% он заполняет дорожку. Дорожка по умолчанию — <code>h-1</code> с <code>bg-muted</code>; индикатор — <code>bg-primary</code>. Используйте <code>aria-label</code> у каждой полосы, так как компонент не отображает видимый текст.',
        ],
        'labelled-tasks' => [
            'title' => 'Задачи с метками',
            'description' => 'Совместите Progress с названием задачи и процентом. Компонент отображает только полосу и её ARIA-атрибуты, поэтому видимая метка и число всегда ваши.',
            'note' => 'Держите метку короткой и помещайте число в span с tabular-nums, чтобы текст не сдвигался при изменении значения. Используйте <code>aria-label</code> или <code>aria-labelledby</code>, чтобы дать скринридерам тот же контекст.',
        ],
        'accessible-labels' => [
            'title' => 'Доступные метки',
            'description' => 'У progressbar нет видимой метки. Используйте aria-label для короткого названия или aria-labelledby, чтобы указать на видимый текст. aria-valuetext передаётся насквозь для человекочитаемого значения, например "72 percent" или "3 of 4 GB".',
            'note' => 'Компонент вычисляет <code>aria-valuemin</code>, <code>aria-valuemax</code> и <code>aria-valuenow</code> и исключает их из пользовательских атрибутов. <code>aria-label</code>, <code>aria-labelledby</code> и <code>aria-valuetext</code> передаются корневому элементу без изменений. Progress не фокусируется и не имеет клавиатурного взаимодействия.',
        ],
        'simulation-start-pause-resume-and-reset' => [
            'title' => 'Симуляция: старт, пауза, продолжение и сброс',
            'description' => 'Start Simulation сбрасывает полосу в 0% и продвигает её на 2% каждые 100 мс до 100%. Pause останавливает таймер, Resume продолжает с текущего значения, а Reset возвращает 0% и останавливает таймер. Симуляция автоматически останавливается на 100% и показывает Completed.',
            'note' => 'Может существовать только один таймер: каждый старт или продолжение сначала очищает предыдущий интервал, Start отключается во время работы или паузы, а повторные вызовы контроллера игнорируются. Таймер очищается при <code>pagehide</code> и в Alpine <code>destroy()</code>. Полоса учитывает <code>prefers-reduced-motion</code>: у индикатора есть <code>motion-reduce:transition-none</code>, поэтому при уменьшенном движении он перепрыгивает между значениями без CSS-перехода.',
        ],
        'scenario-file-upload' => [
            'title' => 'Сценарий: загрузка файла',
            'description' => 'Реалистичная строка загрузки с видимой меткой "Uploading file" и динамическим процентом. Upload next chunk добавляет 15% (до 100%); Reset возвращает 35%.',
            'note' => 'Значение живёт в Alpine и отправляется в progressbar через <code>ui-progress-set</code>, поэтому <code>aria-valuenow</code>, <code>data-value</code> и заполнение обновляются вместе. В реальной загрузке замените кнопку событиями прогресса вашего загрузчика или свойством Livewire и перерендерите или отправьте то же событие.',
        ],
        'scenario-installing-application' => [
            'title' => 'Сценарий: установка приложения',
            'description' => 'Строка установки с видимой меткой "Installing application" и меняющимся значением. Next step продвигает на 25% через 0%, 25%, 50%, 75% и 100%; Reset возвращает 0%.',
            'note' => 'Метка процента и полоса Progress разделяют одно значение Alpine. Когда полоса достигает 100%, кнопка Next step отключается.',
        ],
        'scenario-several-tasks' => [
            'title' => 'Сценарий: несколько задач',
            'description' => 'Отрендерите несколько полос Progress с разными значениями, чтобы показать группу независимых задач или чеклист. У каждой полосы своё значение и доступное имя.',
            'note' => 'Дайте каждой progressbar уникальный <code>aria-label</code> или <code>aria-labelledby</code>, чтобы пользователи скринридеров могли различать задачи. У Progress нет встроенной раскладки списка; отступы и метки — обычная Tailwind-разметка.',
        ],
        'custom-size-and-colour' => [
            'title' => 'Свой размер и цвет',
            'description' => 'Меняйте высоту, цвет дорожки и цвет индикатора Tailwind-утилитами в class. Tailwind Merge позволяет h-2, h-3 и bg-* заменить значения по умолчанию h-1 и bg-muted, а произвольный вариант нацеливается на внутренний индикатор.',
            'note' => 'Используйте <code>[&amp;_[data-slot=progress-indicator]]:bg-emerald-500</code>, чтобы окрасить заполнение, не меняя компонент. Размеры остаются в rem: <code>h-1</code> — 0.25rem, <code>h-2</code> — 0.5rem, <code>h-3</code> — 0.75rem.',
        ],
        'custom-maximum' => [
            'title' => 'Свой максимум',
            'description' => 'Задайте max, чтобы работать в шагах, файлах, мегабайтах или любой другой единице. Заполненная часть равна (value / max) * 100, а aria-valuemax сообщает max. Все три полосы ниже показывают одинаковое визуальное заполнение 25%, кроме последней, которая показывает 3 из 10 = 30%.',
            'note' => '<code>value=25, max=100</code> даёт 25%; <code>value=50, max=200</code> даёт 25%; <code>value=3, max=10</code> даёт 30%. Доступное значение — <code>aria-valuenow=value</code>, поэтому скринридер сообщает число в вашей единице.',
        ],
        'blade-code-and-dynamic-values' => [
            'title' => 'Blade-код и динамические значения',
            'description' => 'Progress принимает статическое значение или значение из PHP-переменной. Этот превью показывает оба варианта; в реальном приложении $progress обычно приходит из серверной логики или интеграции с JavaScript.',
            'note' => 'Blade рендерит один раз на сервере. Изменение <code>$progress</code> в PHP позже само по себе не обновляет DOM: страница должна перерендериться (новый запрос, Livewire или AJAX-частичный). Для клиентских обновлений без полного перерендера используйте Alpine-компонент <code>uiProgress</code>: вызовите <code>Alpine.$data(root).setValue(50)</code> или отправьте <code>ui-progress-set</code> с <code>detail: { value: 50 }</code> на progressbar. Это обновит <code>aria-valuenow</code>, <code>data-value</code> и заполнение, как показано в интерактивных примерах выше.',
        ],
        'edge-values-and-clamping' => [
            'title' => 'Краевые значения и ограничение',
            'description' => 'Посмотрите, что происходит на границах. Отрицательное значение становится 0, значение выше max становится max, а max 0 или меньше отображает пустую полосу. aria-valuenow всегда остаётся в пределах 0..max, поэтому вспомогательная технология получает корректный диапазон.',
            'note' => 'Для <code>value=-20</code> и <code>value=250</code> визуальное заполнение и <code>aria-valuenow</code>, <code>data-value</code> ограничиваются: отрицательное становится 0, выше max становится max. При <code>max=0</code> полоса пуста, <code>aria-valuemax=0</code> и <code>aria-valuenow=0</code>. Нечисловые значения тоже откатываются к 0.',
        ],
    ],
    'api' => [
        'x-ui::progress' => [
            'description' => 'отображает полосу прогресса с семантикой progressbar.',
            'props' => [
                'value' => 'Текущее значение (по умолчанию 0).',
                'max' => 'Максимальное значение (по умолчанию 100).',
                'class' => 'Объединяется с классами дорожки; используйте для высоты, ширины и цвета.',
                'aria-label' => 'Передаётся корневому элементу без изменений.',
                'aria-labelledby' => 'Передаётся корневому элементу без изменений.',
                'aria-valuetext' => 'Передаётся корневому элементу без изменений.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'events' => [
                'ui-progress-change' => 'Генерируется uiProgress при изменении значения через setValue или ui-progress-set. Всплывает.',
            ],
            'notes' => '<p>Разметка: корневой <code>div</code> с <code>role=&quot;progressbar&quot;</code>, <code>aria-valuemin=&quot;0&quot;</code>, <code>aria-valuemax</code> (разрешённый max), <code>aria-valuenow</code> (ограниченное value), <code>data-slot=&quot;progress&quot;</code>, <code>data-value</code>, <code>data-max</code> и <code>x-data=&quot;uiProgress({value, max})&quot;</code>. Дочерний <code>div</code> с <code>data-slot=&quot;progress-indicator&quot;</code> имеет <code>size-full flex-1 bg-primary transition-all motion-reduce:transition-none</code> и inline <code>transform: translateX(-N%)</code>, создающий заполнение. Дорожка — <code>relative flex h-1 w-full items-center overflow-x-hidden rounded-full bg-muted</code>.</p>
      <p class="mt-2">Обработка значения: <code>resolvedMax = max(0, numeric(max))</code>, <code>current = max(0, min(resolvedMax, numeric(value)))</code>, <code>percentage = resolvedMax &gt; 0 ? current / resolvedMax * 100 : 0</code>. Примеры: <code>value=25, max=100</code> даёт 25%; <code>value=50, max=200</code> даёт 25%; <code>value=3, max=10</code> даёт 30%. Отрицательные значения отображаются пустыми; значения выше max — полными; <code>max=0</code> или отрицательный max отображается пустым. <code>aria-valuenow</code> ограничивается, поэтому никогда не превышает <code>aria-valuemax</code>. Отдельного неопределённого состояния нет; используйте Skeleton или Spinner, когда прогресс неизвестен.</p>
      <p class="mt-2">Динамические значения: Alpine-компонент <code>uiProgress</code> слушает <code>ui-progress-set</code> на корне progressbar с <code>detail.value</code> и предоставляет <code>setValue(value)</code>. Оба обновляют <code>aria-valuenow</code>, <code>data-value</code>, <code>aria-valuemax</code> и стиль индикатора, затем отправляют <code>ui-progress-change</code>, когда значение изменилось. Пример: <code>const root = $refs.progressWrap.querySelector(&quot;[data-slot=progress]&quot;); root.dispatchEvent(new CustomEvent(&quot;ui-progress-set&quot;, { detail: { value: 60 } }));</code> или <code>Alpine.$data(root).setValue(60)</code>. Несколько полос прогресса работают независимо. <code>max</code> задаётся во время рендера; чтобы изменить его, перерендерите компонент. У компонента нет опроса и таймеров. В приложениях с серверным рендером обновляйте <code>value</code> на сервере (Livewire, полный запрос) или изменяйте через Alpine API из JavaScript; Blade сам по себе не обновляет DOM при изменении PHP-переменной.</p>
      <p class="mt-2">A11y: у компонента нет встроенной видимой метки или текста процента — добавьте собственную строку метки и задайте <code>aria-label</code> или <code>aria-labelledby</code>. <code>aria-valuetext</code> не генерируется, поэтому добавляйте его, когда визуальное заполнение нуждается в текстовом эквиваленте, например "3 of 4 GB". Progress не имеет фокусируемого элемента и клавиатурного взаимодействия.</p>
      <p class="mt-2">Стилизация и ограничения: встроенных вариантов, размеров, вертикальной ориентации или слота метки нет; ширина равна 100% родителя, поэтому ограничивайте её обёрткой или <code>class</code>. <code>class</code> объединяется через Tailwind Merge: высота и цвет дорожки переопределяют значения по умолчанию, а <code>[&amp;_[data-slot=progress-indicator]]:bg-emerald-500</code> окрашивает индикатор. Переход учитывает <code>prefers-reduced-motion</code> через <code>motion-reduce:transition-none</code>. Только <code>value</code> и <code>max</code> являются пропами; все остальные поддерживаемые атрибуты перечислены выше.</p>',
        ],
    ],
];
