<?php

return [
    'prose' => [
        'p1' => 'Dialog — модальное окно, построенное из триггера, телепортированной панели содержимого и overlay. Закрывается по Escape, клику на backdrop или кнопке закрытия, удерживает фокус внутри панели, пока открыт, предотвращает прокрутку страницы и возвращает фокус к триггеру при закрытии.',
    ],
    'examples' => [
        'basic-dialog' => [
            'title' => 'Базовый dialog',
            'description' => 'Поместите Dialog Trigger и Dialog Content внутрь Dialog. Dialog Content перемещается в body через teleport, поэтому не обрезается переполнением родителя. При открытии фокус переходит к первому фокусируемому элементу (или элементу с [autofocus]); Tab и Shift+Tab остаются внутри панели; Escape и клик по overlay закрывают её.',
            'note' => 'У триггера есть aria-haspopup="dialog" и aria-expanded; у содержимого — role="dialog", aria-modal="true", data-state open/closed и tabindex="-1". У overlay тоже есть data-state. Кнопка закрытия по умолчанию управляется show-close у Dialog Content.',
        ],
        'no-close-button-and-no-backdrop-close' => [
            'title' => 'Без кнопки закрытия и без закрытия по backdrop',
            'description' => 'Установите show-close в false у Dialog Content, чтобы убрать X в углу. Установите close-on-backdrop в false у Dialog, чтобы dialog оставался открытым при клике по overlay. Escape по-прежнему закрывает dialog; используйте Dialog Close или кнопку с hide() для закрытия.',
        ],
        'wider-dialog-with-scrolling-content' => [
            'title' => 'Более широкий dialog с прокручиваемым содержимым',
            'description' => 'Добавьте классы ширины к Dialog Content, например sm:max-w-lg, чтобы изменить ширину панели. Поместите длинное содержимое в контейнер прокрутки, чтобы шапка и футер оставались видимыми на маленьких экранах.',
        ],
        'custom-close-button' => [
            'title' => 'Пользовательская кнопка закрытия',
            'description' => 'Используйте Dialog Close в любом месте области dialog, чтобы отрендерить кнопку, вызывающую hide(). Передавайте собственные классы или содержимое, чтобы соответствовать дизайну.',
        ],
    ],
    'api' => [
        'x-ui::dialog' => [
            'description' => 'отображает модальный dialog с overlay, телепортированной панелью содержимого и управлением фокусом.',
            'props' => [
                'class' => 'Пользовательские Tailwind-классы, объединяемые с внутренними классами компонента через Tailwind Merge.',
                'open' => 'Начальное состояние открытия.',
                'closeOnBackdrop' => 'Закрывать dialog при клике по overlay.',
            ],
            'slots' => [
                'default' => 'Dialog Trigger и Dialog Content.',
            ],
            'notes' => '<p class="font-medium text-foreground">Подкомпоненты</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::dialog-trigger</code> — открывает dialog; проп <code>disabled</code>; атрибут <code>aria-expanded</code> привязан к состоянию.</li>
        <li><code>x-ui::dialog-content</code> — телепортированная панель; проп <code>showClose</code> (по умолчанию true). Добавляйте классы ширины, такие как <code>sm:max-w-lg</code>.</li>
        <li><code>x-ui::dialog-header</code>, <code>x-ui::dialog-title</code>, <code>x-ui::dialog-description</code>, <code>x-ui::dialog-footer</code> — части раскладки.</li>
        <li><code>x-ui::dialog-close</code> — кнопка, закрывающая dialog.</li>
      </ul>
      <p class="mt-2">Поведение: при открытии блокируется прокрутка body, фокус переходит к <code>[autofocus]</code> или первому фокусируемому элементу в содержимом; Tab/Shift+Tab захватываются; Escape и клик по backdrop закрывают (если только <code>closeOnBackdrop</code> не false); фокус возвращается к ранее сфокусированному элементу. Используйте <code>hide()</code> или <code>show($event)</code> в выражениях Alpine для управления. Dialog можно вкладывать; у каждого экземпляра своё состояние.</p>',
        ],
    ],
];
