@php
$c = app(\App\Content\ContentRepository::class)->demo('stats-counter');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::stats-counter :value="1280" label="Downloads" suffix="+" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="1280" label="Downloads" suffix="+" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="alignment" :title="$c['examples']['alignment']['title']" :description="$c['examples']['alignment']['description'] ?? null" :note="$c['examples']['alignment']['note'] ?? null">
    <x-slot:preview>
      <div class="grid max-w-2xl gap-6 sm:grid-cols-3">
        <x-ui::stats-counter :value="1200" label="Left aligned" align="left" />
        <x-ui::stats-counter :value="1200" label="Centered" align="center" />
        <x-ui::stats-counter :value="1200" label="Right aligned" align="right" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="1200" label="Left aligned" align="left" />
<x-ui::stats-counter :value="1200" label="Centered" align="center" />
<x-ui::stats-counter :value="1200" label="Right aligned" align="right" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-end gap-8">
        <x-ui::stats-counter :value="42" label="Small" size="sm" />
        <x-ui::stats-counter :value="42" label="Default" size="default" />
        <x-ui::stats-counter :value="42" label="Large" size="lg" />
        <x-ui::stats-counter :value="42" label="Extra large" size="xl" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="42" label="Small" size="sm" />
<x-ui::stats-counter :value="42" label="Default" size="default" />
<x-ui::stats-counter :value="42" label="Large" size="lg" />
<x-ui::stats-counter :value="42" label="Extra large" size="xl" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="icons" :title="$c['examples']['icons']['title']" :description="$c['examples']['icons']['description'] ?? null" :note="$c['examples']['icons']['note'] ?? null">
    <x-slot:preview>
      <div class="grid max-w-2xl gap-6 sm:grid-cols-3">
        <x-ui::stats-counter :value="86" label="Users" icon="users" />
        <x-ui::stats-counter :value="99.9" label="Uptime" suffix="%" decimals="1" icon="activity" />
        <x-ui::stats-counter :value="24" label="Support" suffix="/7" icon="headphones" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="86" label="Users" icon="users" />
<x-ui::stats-counter :value="99.9" label="Uptime" suffix="%" decimals="1" icon="activity" />
<x-ui::stats-counter :value="24" label="Support" suffix="/7" icon="headphones" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="spacing" :title="$c['examples']['spacing']['title']" :description="$c['examples']['spacing']['description'] ?? null" :note="$c['examples']['spacing']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-end gap-8">
        <x-ui::stats-counter :value="7" label="Compact" spacing="sm" />
        <x-ui::stats-counter :value="7" label="Default" spacing="default" />
        <x-ui::stats-counter :value="7" label="Comfortable" spacing="lg" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="7" label="Compact" spacing="sm" />
<x-ui::stats-counter :value="7" label="Default" spacing="default" />
<x-ui::stats-counter :value="7" label="Comfortable" spacing="lg" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="horizontal" :title="$c['examples']['horizontal']['title']" :description="$c['examples']['horizontal']['description'] ?? null" :note="$c['examples']['horizontal']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::stats-counter :value="156" label="Projects delivered" layout="horizontal" icon="briefcase" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="156" label="Projects delivered" layout="horizontal" icon="briefcase" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="details" :title="$c['examples']['details']['title']" :description="$c['examples']['details']['description'] ?? null" :note="$c['examples']['details']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::stats-counter :value="99.98" label="Availability" description="Measured over the last 30 days" decimals="2" suffix="%" align="left" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::stats-counter :value="99.98" label="Availability" description="Measured over the last 30 days" decimals="2" suffix="%" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="grid" :title="$c['examples']['grid']['title']" :description="$c['examples']['grid']['description'] ?? null" :note="$c['examples']['grid']['note'] ?? null">
    <x-slot:preview>
      <div class="grid max-w-3xl gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui::stats-counter :value="1280" label="Downloads" suffix="+" icon="download" align="center" />
        <x-ui::stats-counter :value="86" label="Users" icon="users" align="center" />
        <x-ui::stats-counter :value="99.9" label="Uptime" suffix="%" decimals="1" icon="activity" align="center" />
        <x-ui::stats-counter :value="24" label="Support" suffix="/7" icon="headphones" align="center" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
  <x-ui::stats-counter :value="1280" label="Downloads" suffix="+" icon="download" align="center" />
  <x-ui::stats-counter :value="86" label="Users" icon="users" align="center" />
  <x-ui::stats-counter :value="99.9" label="Uptime" suffix="%" decimals="1" icon="activity" align="center" />
  <x-ui::stats-counter :value="24" label="Support" suffix="/7" icon="headphones" align="center" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'stats-counter',
  'title' => 'x-ui::stats-counter',
  'props' => [
    ['value', 'int|float', '0'],
    ['label', 'string', ''],
    ['description', 'string', ''],
    ['prefix', 'string', ''],
    ['suffix', 'string', ''],
    ['decimals', 'int', '0'],
    ['duration', 'int', '1200'],
    ['animated', 'bool', 'true'],
    ['size', 'string', 'default'],
    ['align', 'string', 'left'],
    ['layout', 'string', 'vertical'],
    ['icon', 'string|null', 'null'],
    ['iconSize', 'string', 'default'],
    ['spacing', 'string', 'default'],
    ['labelSize', 'string', 'default'],
    ['descriptionSize', 'string', 'default'],
    ['valueClass', 'string', ''],
    ['labelClass', 'string', ''],
    ['descriptionClass', 'string', ''],
    ['iconClass', 'string', ''],
    ['class', 'string', '—'],
  ],
  'events' => [
    ['ui-stats-complete', '{ value }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>