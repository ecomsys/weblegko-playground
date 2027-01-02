@php
$c = app(\App\Content\ContentRepository::class)->demo('phone-input');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::phone-input name="phone" country="US" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::phone-input name="phone" country="US" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'phone-input',
  'title' => 'x-ui::phone-input',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string', 'phone'],
    ['value', 'string', ''],
    ['country', 'string', 'US'],
    ['disabled', 'bool', 'false'],
    ['required', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['showFlags', 'bool', 'true'],
    ['placeholder', 'string', 'Phone number'],
  ],
  'events' => [

  ],
  'slots' => [
    ['—'],

  ],
])
</div>
