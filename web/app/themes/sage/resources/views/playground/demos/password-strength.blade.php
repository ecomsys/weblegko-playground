@php
$c = app(\App\Content\ContentRepository::class)->demo('password-strength');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::password-strength name="password" :min-length="8" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::password-strength name="password" :min-length="8" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'password-strength',
  'title' => 'x-ui::password-strength',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string', 'password'],
    ['value', 'string', ''],
    ['minLength', 'int', '8'],
    ['showCriteria', 'bool', 'true'],
    ['showToggle', 'bool', 'true'],
    ['disabled', 'bool', 'false'],
    ['required', 'bool', 'false'],
    ['autocomplete', 'string', 'new-password'],
  ],
  'events' => [

  ],
  'slots' => [
    ['—'],

  ],
])
</div>
