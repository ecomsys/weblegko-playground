<?php

return [
    'title' => 'Доступность',
    'description' => 'ARIA-роли, клавиатурная навигация, управление фокусом и поведение компонентов в текущей реализации.',
    'codeTitles' => [],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Что реализует библиотека</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI следует разметке и паттернам взаимодействия shadcn/ui. Компоненты задают роли, ARIA-атрибуты
      и data-атрибуты, а интерактивные модули добавляют обработку клавиатуры и управление фокусом. Библиотека
      не проходила аудит на соответствие WCAG третьей стороной, и автоматические проверки не заменяют тестирование
      с реальным скринридером. Разделы ниже описывают поведение, присутствующее в коде.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Диалоги, панели, drawer и alert dialog</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Содержимое порталится в body через Alpine teleport. У Dialog, Sheet и Drawer содержимое имеет role="dialog"; у Alert Dialog — role="alertdialog". Все используют aria-modal="true" и tabindex="-1".</li>
      <li>У триггеров есть aria-haspopup="dialog", и aria-expanded связан с состоянием открытия. Отключённые триггеры не открывают диалог.</li>
      <li>При открытии диалога фокус переходит к элементу с атрибутом autofocus, если он есть, иначе к первому фокусируемому элементу, иначе к корню содержимого. Tab и Shift+Tab остаются внутри содержимого, пока оно открыто.</li>
      <li>Escape закрывает все четыре типа диалогов. Dialog, Sheet и Drawer также закрываются по клику на backdrop; Alert Dialog по умолчанию игнорирует клики на backdrop (closeOnBackdrop равно false).</li>
      <li>Пока открыто, прокрутка body блокируется (overflow hidden). При закрытии фокус возвращается к элементу, который имел фокус до открытия триггером.</li>
      <li>Dialog Content по умолчанию отрисовывает кнопку закрытия (show-close="true" у компонента). Ручки Drawer — кнопки с aria-label="Drag to close".</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Popover</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Триггер — кнопка с aria-haspopup="dialog" и aria-expanded, связанным с состоянием открытия.</li>
      <li>Содержимое Popover имеет role="dialog" и tabindex="-1". При открытии фокус переходит в содержимое.</li>
      <li>Escape закрывает popover и возвращает фокус к триггеру. Клик снаружи закрывает его. Выход фокуса за пределы триггера и содержимого закрывает его через обработчик focusout.</li>
      <li>Popover — плавающий слой, позиционируемый от триггера. Его содержимое порталится в общий корень портала и следует за триггером при прокрутке и изменении размера. Содержимое использует focusout и клик снаружи, а не полную модальную ловушку фокуса.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tooltip</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Триггер tooltip отрисовывает нативную кнопку с type="button". Он открывается при mouseenter и focus, закрывается при mouseleave и blur.</li>
      <li>Escape скрывает открытый tooltip через слушатель keydown window на корне tooltip. Содержимое имеет role="tooltip" и data-state open или closed.</li>
      <li>Содержимое tooltip имеет pointer-events-none, поэтому никогда не блокирует клики. Элемент стрелки имеет aria-hidden="true".</li>
      <li>Содержимое порталится и позиционируется фиксированными координатами. Оно закрывается, когда триггер покидает viewport или обрезанный прокручиваемый предок.</li>
      <li>Триггер не получает автоматический aria-describedby, указывающий на содержимое tooltip. Видимый текст триггера должен нести доступное имя; для триггеров только с иконкой добавьте aria-label. Tooltip не заменяет метки и элементы управления внутри формы.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Меню, select, combobox и command</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[40rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Компонент</th>
            <th class="px-3 py-2 font-medium">Роли и атрибуты</th>
            <th class="px-3 py-2 font-medium">Клавиатурное поведение в текущем коде</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Dropdown Menu, Menubar</td>
            <td class="px-3 py-2 text-muted-foreground">У триггера есть aria-haspopup="menu" и aria-expanded. Содержимое имеет role="menu" и tabindex="-1"; элементы имеют role="menuitem" и tabindex="-1", отключённые элементы disabled и data-disabled="true".</td>
            <td class="px-3 py-2 text-muted-foreground">Стрелки перемещают по элементам, Enter или Space выбирают, Escape закрывает и возвращает фокус к триггеру, Home и End переходят к концам. Наведение на элемент фокусирует его.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Context Menu</td>
            <td class="px-3 py-2 text-muted-foreground">Содержимое и элементы используют роли menu и menuitem. Триггер — нестилизованный div с tabindex="-1", открывается по событию contextmenu.</td>
            <td class="px-3 py-2 text-muted-foreground">Навигация по меню использует те же клавиши, что и Dropdown Menu. Сам триггер не находится в порядке табуляции; добавьте собственную точку входа с клавиатуры или фокусируемую разметку, если пользователям нужно открывать его без указателя.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Select</td>
            <td class="px-3 py-2 text-muted-foreground">Триггер имеет role="combobox", aria-haspopup="listbox" и aria-expanded. Содержимое имеет role="listbox"; элементы имеют role="option" и aria-selected.</td>
            <td class="px-3 py-2 text-muted-foreground">Триггер открывается через Enter, Space или ArrowDown, стрелки и Home/End перемещают по опциям, Enter/Space выбирают, Escape закрывает. Фильтрация происходит по мере ввода.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Combobox</td>
            <td class="px-3 py-2 text-muted-foreground">Поле имеет role="combobox", aria-expanded и aria-autocomplete="list". Список имеет role="listbox"; элементы — role="option" с aria-selected.</td>
            <td class="px-3 py-2 text-muted-foreground">Стрелки Up/Down навигируют; Home/End переходят; Enter выбирает активную опцию; Escape закрывает; Tab закрывает. Фильтрация происходит по мере ввода.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Command</td>
            <td class="px-3 py-2 text-muted-foreground">Элементы имеют role="option" с aria-selected и состоянием data-selected. Отключённые элементы помечены data-disabled="true".</td>
            <td class="px-3 py-2 text-muted-foreground">ArrowUp/ArrowDown, Home/End и Enter обрабатываются uiCommand. Компонент генерирует выбор; сам command не управляет глобальным сочетанием.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Вкладки, аккордеоны, переключатели и элементы форм</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>У Tabs List есть role="tablist"; каждый триггер имеет role="tab", aria-selected и скользящий tabindex. Стрелки перемещают между вкладками в текущей ориентации, Home и End переходят к первой и последней вкладке, а Tab Content имеет role="tabpanel".</li>
      <li>Триггеры аккордеона связывают aria-expanded и data-state; ArrowDown/ArrowUp, Home и End перемещают между триггерами. Корень аккордеона обрабатывает keydown; активация через Enter/Space обеспечивается нативной кнопкой.</li>
      <li>Toggle и Toggle Group используют кнопки с aria-pressed; Checkbox и Switch используют нативные input с метками; Radio Group использует role="radiogroup" и нативные radio input; Slider использует нативный range input.</li>
      <li>У Progress есть role="progressbar", и он вычисляет aria-valuemin, aria-valuemax и aria-valuenow из value и max. Значение ограничивается между 0 и max.</li>
      <li>У Spinner есть role="status" и aria-label. Предоставляйте понятную метку для выполняемой задачи.</li>
      <li>Date Time Picker открывает объединённый диалог с календарём и временем. Триггер имеет role="combobox", aria-haspopup="dialog", aria-expanded, aria-controls, aria-required и aria-invalid; выбранное значение передаётся как значение поля. Календарь использует role="grid" с role="row", role="columnheader" и role="gridcell" (aria-selected и aria-current="date"), списки часов и минут — role="listbox" с role="option", aria-selected и roving tabindex, переключатель AM/PM — aria-pressed. Стрелки, Home/End и PageUp/PageDown перемещают по календарю, стрелки, Home и End — по спискам времени, ArrowLeft/ArrowRight переключают часы и минуты. Tab выходит из окна без ловушки фокуса, Escape и Done закрывают окно и возвращают фокус на триггер.</li>
      <li>Time Picker — самостоятельный диалог выбора времени без календаря. Триггер имеет role="combobox", aria-haspopup="dialog", aria-expanded, aria-controls, aria-required и aria-invalid; выбранное время передаётся как значение поля. Списки часов и минут используют role="listbox" с role="option", aria-selected и roving tabindex, переключатель AM/PM — aria-pressed. Стрелки, Home и End перемещают и выбирают время, ArrowLeft/ArrowRight переключают часы и минуты, Tab выходит из окна без ловушки фокуса, Escape и Done закрывают окно и возвращают фокус на триггер.</li>
      <li>Оба пикера объявляют выбранное значение через скрытую область role="status" (aria-live="polite"), а ошибку обязательного поля — через role="alert" и aria-describedby у триггера.</li>
      <li>Кнопки, поля и триггеры показывают видимое кольцо фокуса через утилиты focus-visible; отключённые элементы используют нативный атрибут disabled и стили disabled.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Обязанности автора</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Давайте каждой кнопке и триггеру только с иконкой aria-label или видимый текст. Компонент Icon по умолчанию скрывает декоративные SVG.</li>
      <li>Используйте компоненты Label с for и совпадающим id поля. Placeholder не является меткой.</li>
      <li>Используйте aria-invalid и видимый текст ошибки для ошибок валидации. Не полагайтесь только на цвет.</li>
      <li>Используйте Alert Dialog для деструктивных подтверждений, Dialog или Sheet для редактируемого содержимого, а Popover для короткого немодального содержимого.</li>
      <li>Держите текст tooltip коротким. Tooltip не заменяет доступное имя его триггера.</li>
      <li>Тестируйте финальную страницу с клавиатурой и скринридером. Библиотека предоставляет поведенческие примитивы, но ваши метки, заголовки и окружающая разметка определяют итоговый результат.</li>
    </ul>
  </section>',
];
