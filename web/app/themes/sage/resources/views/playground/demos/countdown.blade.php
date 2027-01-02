@php
$c = app(\App\Content\ContentRepository::class)->demo('countdown');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::countdown :duration="86400 + 3600 + 120 + 45" show-labels />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::countdown :duration="90165" show-labels />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="compact" :title="$c['examples']['compact']['title']" :description="$c['examples']['compact']['description'] ?? null" :note="$c['examples']['compact']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::countdown :duration="3661" :show-days="false" show-labels />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::countdown :duration="3661" :show-days="false" show-labels />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="specific-date" :title="$c['examples']['specific-date']['title']" :description="$c['examples']['specific-date']['description'] ?? null" :note="$c['examples']['specific-date']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::countdown to="2027-12-31 23:59:59" show-labels />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::countdown to="2027-12-31 23:59:59" show-labels />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="completion" :title="$c['examples']['completion']['title']" :description="$c['examples']['completion']['description'] ?? null" :note="$c['examples']['completion']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-md" x-data="{ finished: false }" x-on:ui-countdown-complete="finished = true">
        <x-ui::countdown :duration="15" show-labels />
        <p class="mt-3 text-sm font-medium text-primary" x-show="finished" style="display:none">The countdown has finished.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ finished: false }" x-on:ui-countdown-complete="finished = true">
  <x-ui::countdown :duration="15" show-labels />
  <p x-show="finished">The countdown has finished.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sale" :title="$c['examples']['sale']['title']" :description="$c['examples']['sale']['description'] ?? null" :note="$c['examples']['sale']['note'] ?? null">
    <x-slot:preview>
      <div class="inline-flex flex-col items-start gap-3 rounded-lg border border-destructive/30 bg-destructive/5 px-4 py-3">
        <p class="text-sm font-semibold text-destructive">Sale ends in</p>
        <x-ui::countdown :duration="7200" size="lg" show-labels />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="rounded-lg border border-destructive/30 bg-destructive/5 p-4">
  <p class="mb-3 text-sm font-semibold text-destructive">Sale ends in</p>
  <x-ui::countdown :duration="7200" size="lg" show-labels />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="expired" :title="$c['examples']['expired']['title']" :description="$c['examples']['expired']['description'] ?? null" :note="$c['examples']['expired']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::countdown to="2020-01-01 00:00:00" expired-label="Offer expired" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::countdown to="2020-01-01 00:00:00" expired-label="Offer expired" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="grid max-w-md gap-4">
        <div>
          <p class="mb-2 text-xs font-medium text-muted-foreground">Small</p>
          <x-ui::countdown :duration="3600" size="sm" :show-labels="false" />
        </div>
        <div>
          <p class="mb-2 text-xs font-medium text-muted-foreground">Default</p>
          <x-ui::countdown :duration="3600" size="default" show-labels />
        </div>
        <div>
          <p class="mb-2 text-xs font-medium text-muted-foreground">Large</p>
          <x-ui::countdown :duration="3600" size="lg" show-labels />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::countdown :duration="3600" size="sm" :show-labels="false" />
<x-ui::countdown :duration="3600" size="default" show-labels />
<x-ui::countdown :duration="3600" size="lg" show-labels />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="short-test" :title="$c['examples']['short-test']['title']" :description="$c['examples']['short-test']['description'] ?? null" :note="$c['examples']['short-test']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-md" x-data="{ run: true }">
        <div class="mb-3 flex gap-2">
          <x-ui::button type="button" size="sm" x-on:click="run = false; $nextTick(() => run = true)">Restart 30-second test</x-ui::button>
        </div>
        <template x-if="run">
          <x-ui::countdown :duration="30" show-labels />
        </template>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ run: true }">
  <button type="button" x-on:click="run = false; $nextTick(() => run = true)">Restart</button>
  <template x-if="run">
    <x-ui::countdown :duration="30" show-labels />
  </template>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'countdown',
  'title' => 'x-ui::countdown',
  'props' => [
    ['to', 'string|int|null', 'null'],
    ['duration', 'int|null', 'null'],
    ['label', 'string', 'Countdown'],
    ['expiredLabel', 'string', 'Time is up'],
    ['showDays', 'bool', 'true'],
    ['showHours', 'bool', 'true'],
    ['showMinutes', 'bool', 'true'],
    ['showSeconds', 'bool', 'true'],
    ['showLabels', 'bool', 'true'],
    ['size', 'string', 'default'],
    ['labels', 'array', '[]'],
    ['class', 'string', '—'],
  ],
  'events' => [
    ['ui-countdown-complete', '{ label }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>