@php
$c = app(\App\Content\ContentRepository::class)->demo('pagination')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-pagination"
  :title="$c['examples']['basic-pagination']['title']"
  :description="$c['examples']['basic-pagination']['description'] ?? null"
  :note="$c['examples']['basic-pagination']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::pagination>
        <x-ui::pagination-content>
          <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">3</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
        </x-ui::pagination-content>
      </x-ui::pagination>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::pagination>
  <x-ui::pagination-content>
    <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">3</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
  </x-ui::pagination-content>
</x-ui::pagination>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-labels-and-wider-links"
  :title="$c['examples']['custom-labels-and-wider-links']['title']"
  :description="$c['examples']['custom-labels-and-wider-links']['description'] ?? null"
  :note="$c['examples']['custom-labels-and-wider-links']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::pagination>
        <x-ui::pagination-content>
          <x-ui::pagination-item><x-ui::pagination-previous href="#" text="Back" /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">1</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">3</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">12</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-next href="#" text="Forward" /></x-ui::pagination-item>
        </x-ui::pagination-content>
      </x-ui::pagination>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::pagination>
  <x-ui::pagination-content>
    <x-ui::pagination-item><x-ui::pagination-previous href="#" text="Back" /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">1</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">3</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">12</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-next href="#" text="Forward" /></x-ui::pagination-item>
  </x-ui::pagination-content>
</x-ui::pagination>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="many-pages-and-current-page-styling"
  :title="$c['examples']['many-pages-and-current-page-styling']['title']"
  :description="$c['examples']['many-pages-and-current-page-styling']['description'] ?? null"
  :note="$c['examples']['many-pages-and-current-page-styling']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::pagination>
        <x-ui::pagination-content>
          <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">9</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">10</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">11</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">20</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
        </x-ui::pagination-content>
      </x-ui::pagination>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::pagination>
  <x-ui::pagination-content>
    <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">9</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">10</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">11</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">20</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
  </x-ui::pagination-content>
</x-ui::pagination>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'pagination',
  'title' => 'x-ui::pagination',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
