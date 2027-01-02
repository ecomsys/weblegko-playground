@php
$c = app(\App\Content\ContentRepository::class)->demo('form-wizard');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::form-wizard :steps="[
  ['title' => 'Account', 'fields' => [['name' => 'email', 'type' => 'email', 'required' => true]]],
  ['title' => 'Profile', 'fields' => [['name' => 'name', 'type' => 'text']]],
]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::form-wizard :steps="[
  ['title' => 'Account', 'fields' => [['name' => 'email', 'type' => 'email', 'required' => true]]],
  ['title' => 'Profile', 'fields' => [['name' => 'name', 'type' => 'text']]],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'form-wizard',
  'title' => 'x-ui::form-wizard',
  'props' => [
    ['class', 'string', '—'],
    ['steps', 'array', '[]'],
    ['title', 'string|null', 'null'],
    ['description', 'string|null', 'null'],
    ['action', 'string|null', 'null'],
    ['method', 'string', 'post'],
    ['submitLabel', 'string', 'Submit'],
    ['nextLabel', 'string', 'Next'],
    ['backLabel', 'string', 'Previous'],
    ['showProgress', 'bool', 'true'],
  ],
  'events' => [
    ['ui-wizard-submit', '{ values }'],
    ['ui-wizard-change', '{ step }'],
  ],
  'slots' => [
    ['—'],

  ],
])
</div>
