<?php

return [
    'prose' => [
        'p1' => 'Toast-уведомления в Weblegko UI предоставляет Sonner, как в современном shadcn/ui. Отдельного компонента Toast или разметки Toast нет: отрендерите <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">&lt;x-ui::sonner /&gt;</code> один раз в макете и вызывайте помощник <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">toast()</code>. <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">x-ui::toaster</code> — алиас того же компонента. Используйте toast для кратких подтверждений и результатов фоновых операций; используйте Alert Dialog, когда пользователь должен принять решение до продолжения.',
    ],
    'examples' => [
        'showing-a-toast' => [
            'title' => 'Показ toast',
            'description' => 'Добавьте Sonner на страницу и вызывайте toast(message, options) из Alpine. Toast добавляется в стек в настроенном углу, объявляется вежливо и автоматически исчезает через четыре секунды, если не задана duration.',
            'note' => 'Toaster для этой страницы отрендерен в примере алиаса Toaster ниже. В вашем макете добавьте один toaster ближе к концу body; стек порталится и фиксируется в углу окна просмотра.',
        ],
        'toaster-alias' => [
            'title' => 'Алиас Toaster',
            'description' => 'x-ui::toaster — алиас x-ui::sonner и отображает ту же разметку toaster. Используйте любое имя, которое подходит макету; оба принимают position и duration. Этот пример монтирует один toaster на всю страницу в позиции по умолчанию bottom-right.',
            'note' => 'Значения position: top-left, top-center, top-right, bottom-left, bottom-center и bottom-right (по умолчанию). На странице активен только один toaster: последний инициализированный получает toast.',
        ],
        'types-actions-and-dismissal' => [
            'title' => 'Типы, действия и закрытие',
            'description' => 'Используйте помощники типов success, error, warning, info и loading для иконки и цвета. Передавайте action с label и onClick, чтобы предложить кнопку отмены; вызывайте toast.dismiss(id), чтобы убрать один toast, или toast.dismiss(), чтобы очистить стек.',
            'note' => 'Эти кнопки нацелены на единственный toaster, отрендеренный в предыдущем примере. В реальном макете рендерите ровно один toaster ближе к концу body (внутри оболочки приложения допустимо; он перемещается в корень портала).',
        ],
        'loading-toast-updated-by-id' => [
            'title' => 'Загрузочный toast, обновляемый по id',
            'description' => 'Загрузочные toast не истекают по времени. Сохраните id, возвращённый toast.loading, и передайте его в toast.success или toast.error, чтобы обновить тот же toast, когда работа завершится.',
            'note' => 'Обновление с существующим id заменяет поля message, description, type, duration и action и перезапускает таймер автоисчезновения для обновлённого типа.',
        ],
    ],
    'api' => [
        'x-ui::sonner (alias x-ui::toaster)' => [
            'description' => 'стек toast-уведомлений; отдельного компонента Toast нет.',
            'props' => [
                'position' => 'top-left, top-center, top-right, bottom-left, bottom-center или bottom-right.',
                'duration' => 'Время автоисчезновения по умолчанию в миллисекундах; 0 оставляет toast открытым. Загрузочные toast никогда не исчезают автоматически.',
                'class' => 'Объединяется с корневыми классами.',
                'any attributes' => 'Передаётся корневому элементу.',
            ],
            'notes' => '<p>Weblegko UI следует современной модели shadcn/ui: Toast заменён на Sonner. Доступные классы компонентов: <code>Sonner</code> (<code>x-ui::sonner</code>) и <code>Toaster</code> (<code>x-ui::toaster</code>), который отображает то же представление <code>sonner</code>. В библиотеке нет компонентов <code>Toast</code>, <code>ToastTitle</code>, <code>ToastDescription</code>, <code>ToastAction</code> или <code>ToastViewport</code>, несмотря на устаревшее имя страницы Toast.</p>
      <p class="mt-2">Вызов помощника: <code>toast(message, options)</code>, <code>toast.success()</code>, <code>toast.error()</code>, <code>toast.warning()</code>, <code>toast.info()</code>, <code>toast.loading()</code> и <code>toast.dismiss(id?)</code> доступны как <code>window.toast</code> и как Alpine magic <code>$toast</code>. Опции: <code>id</code>, <code>description</code>, <code>type</code>/<code>variant</code>, <code>duration</code>, <code>action: { label, onClick }</code>. Полный JavaScript API и отображаемые DOM-слоты смотрите на странице Sonner.</p>
      <p class="mt-2">A11y и ограничения: toast используют <code>role=&quot;status&quot;</code> с <code>aria-live=&quot;polite&quot;</code>, нативную кнопку действия и кнопку закрытия с меткой <code>Close toast</code>. Фокус не перемещается и не захватывается, а стек не блокирует взаимодействие со страницей и прокрутку. Одного toaster достаточно для большинства страниц. Несколько toaster поддерживаются заданием id каждому и передачей toaster в опциях toast(); toast, вызванные до монтирования toaster, ставятся в очередь и показываются после инициализации. Нет swipe-to-dismiss, паузы при наведении, помощника promise, анимации выхода или пользовательского API событий. Toast не заменяют Alert Dialog для блокирующих решений.</p>',
        ],
    ],
];
