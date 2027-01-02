<?php

return [
    'title' => 'Продакшен и развёртывание',
    'description' => 'Production-сборки Vite, установка Composer, оптимизация Acorn, кеширование и обновление пакета.',
    'codeTitles' => [
        'production.1' => 'Терминал',
        'production.2' => 'layouts/app.blade.php',
        'production.3' => 'Терминал',
        'production.4' => 'Терминал',
        'production.5' => 'Терминал',
        'production.6' => 'Терминал',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Сборка ассетов темы</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core поставляет CSS-токены и runtime, локальные компоненты — свои Blade, CSS и JS. Сборка Vite темы
      компилирует generated-файлы и файлы установленных компонентов вместе с ассетами приложения. Запускайте
      сборку в каталоге темы во время развёртывания или до коммита собранных ассетов, в зависимости от вашей
      политики развёртывания.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.1\']" :code="$snippets[\'production.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Vite записывает вывод в путь, настроенный темой (Playground использует
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">public/build/</code>).
      Blade-layout должен загружать точки входа с помощью директивы
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;vite</code>:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.2\']" :code="$snippets[\'production.2\']" />
    <x-playground.note title="Порядок сборки">
      Установите зависимости Composer до запуска сборки Vite на чистом сервере. CSS и JS темы импортируют
      Core из <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/weblegko/ui/</code>,
      generated-файлы и локальные компоненты из
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      поэтому Vite нуждается в наличии Core и локальных компонентов.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Установка Composer в продакшене</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Установите зависимости темы без пакетов для разработки и сгенерируйте оптимизированный автозагрузчик:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.3\']" :code="$snippets[\'production.3\']" />
    <x-playground.note title="Установка из GitHub до регистрации в Packagist">
      Weblegko UI опубликован на GitHub по адресу https://github.com/ecomsys/weblegko-ui. Пока пакет
      не зарегистрирован в Packagist, устанавливайте его через Composer VCS-репозиторий вместо локального path-репозитория.
      Path-репозиторий указывает на абсолютный локальный каталог и подходит только для разработки. Для
      продакшена удалите path-репозиторий из composer.json темы, добавьте VCS-репозиторий, подключите
      weblegko/ui и выполните composer install --no-dev --optimize-autoloader. Локальные компоненты
      (<code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      lock и generated-файлы) коммитятся в репозиторий темы и доступны на сервере без Registry. Registry нужен
      только для установки, обновления и восстановления компонентов через CLI. После тега v0.1.0 и
      регистрации в Packagist будет достаточно composer require weblegko/ui.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Оптимизация и кеши Acorn</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Acorn может кешировать конфигурацию, события, маршруты, представления и манифест пакета. Запускайте
      оптимизацию после развёртывания, когда окружение финально:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.4\']" :code="$snippets[\'production.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn optimize</code>
      кеширует метаданные фреймворка и скомпилированные представления. Blade Icons предоставляет
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icons:cache</code>,
      и Blade Icons регистрирует её для оптимизации тоже. Явная команда полезна, когда нужно
      контролировать манифест отдельно. Чтобы очистить кеши перед пересборкой:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.5\']" :code="$snippets[\'production.5\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Используйте
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WP_ENV=production</code>
      и отключайте debug-вывод в продакшен-окружении. В Playground скомпилированные представления живут в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/cache/acorn/framework/views/</code>,
      а кешированные файлы манифеста пакета — в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/cache/acorn/framework/cache/</code>.
      Очищайте их после изменений пакета или провайдера.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Обновление Core и локальных компонентов</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      После изменения Core или перехода на опубликованную версию обновите Composer, проверьте целостность
      локальной установки и пересоберите ассеты:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.6\']" :code="$snippets[\'production.6\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Обновление Core через Composer не перезаписывает
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>
      и локальные правки компонентов. Версии самих компонентов обновляются отдельно из Registry:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:update --all</code>.
      CLI не перезаписывает локально изменённые файлы; если появились файлы <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.new</code>,
      сравните их и перенесите нужные изменения вручную. Перед обновлением закоммитьте локальные изменения.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      С текущим symlink path-репозиторием изменения Core появляются без
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer update</code>,
      когда цель symlink смонтирована. Вам всё равно нужна пересборка Vite для изменённого CSS или JavaScript
      и очистка кеша представлений для изменённых Blade-шаблонов. После локальной правки компонента также
      нужна пересборка Vite и очистка Blade-кеша.
    </p>
    <x-playground.note title="Версионирование">
      В собственном файле CHANGELOG пакета есть незарелизенная запись 0.1.0, и тегов релиза пока нет.
      Используйте семантическое версионирование и обновляйте changelog перед публикацией, чтобы потребители
      могли прочитать заметки об обновлении. Шаги восстановления после обновления смотрите в руководстве
      по устранению неполадок.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Чек-лист продакшена</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Зависимости Composer установлены в теме; Core доступен в стабильной версии.</li>
      <li>Локальные компоненты, lock-файл и generated-файлы находятся в репозитории темы и соответствуют weblegko:status --check.</li>
      <li>Production-сборка Vite завершена, и layout темы загружает собранные точки входа.</li>
      <li>Оптимизация Acorn и кеши прогреты после финальной конфигурации.</li>
      <li>Необязательный манифест Blade Icons сгенерирован с помощью icons:cache.</li>
      <li>Debug-режим отключён, и в исходном коде страницы нет диагностических комментариев.</li>
      <li>Тёмная тема, стили фокуса и клавиатурное взаимодействие проверены в production-сборке.</li>
      <li>Документация пакета и CHANGELOG доступны для развёрнутой версии.</li>
    </ul>
  </section>',
];
