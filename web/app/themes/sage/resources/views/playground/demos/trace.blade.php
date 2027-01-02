@php
$c = app(\App\Content\ContentRepository::class)->demo('trace')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="full-showcase"
  :title="$c['examples']['full-showcase']['title']"
  :description="$c['examples']['full-showcase']['description'] ?? null"
  :note="$c['examples']['full-showcase']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid max-w-xl gap-8">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-line status="pending">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Waiting for tool approval</x-ui::trace-title>
    </x-ui::trace-line>

    <x-ui::trace-line status="error">
      <x-ui::trace-icon><x-ui::icon name="alert" /></x-ui::trace-icon>
      <x-ui::trace-title>Request timed out</x-ui::trace-title>
      <x-ui::trace-description>30s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-collapsible>
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Read 3 files</x-ui::trace-title>
          <x-ui::trace-description>0.8s</x-ui::trace-description>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <div class="grid gap-1.5 text-sm">
          <div class="font-mono text-xs">app/UI/Components/Trace/trace.blade.php</div>
          <div class="font-mono text-xs">app/UI/Components/Trace/trace-line.blade.php</div>
          <div class="font-mono text-xs">app/UI/Components/Questionnaire/questionnaire.js</div>
        </div>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>

  <x-ui::trace>
    <x-ui::trace-collapsible :open="true">
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Terminal output</x-ui::trace-title>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <x-ui::code-block size="sm">
          <x-ui::code-block-content code="$ composer install
Done in 2.8s" wrap />
        </x-ui::code-block>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-8">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-line status="pending">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Waiting for tool approval</x-ui::trace-title>
    </x-ui::trace-line>

    <x-ui::trace-line status="error">
      <x-ui::trace-icon><x-ui::icon name="alert" /></x-ui::trace-icon>
      <x-ui::trace-title>Request timed out</x-ui::trace-title>
      <x-ui::trace-description>30s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-collapsible>
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Read 3 files</x-ui::trace-title>
          <x-ui::trace-description>0.8s</x-ui::trace-description>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <div class="grid gap-1.5 text-sm">
          <div class="font-mono text-xs">app/UI/Components/Trace/trace.blade.php</div>
          <div class="font-mono text-xs">app/UI/Components/Trace/trace-line.blade.php</div>
          <div class="font-mono text-xs">app/UI/Components/Questionnaire/questionnaire.js</div>
        </div>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>

  <x-ui::trace>
    <x-ui::trace-collapsible :open="true">
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Terminal output</x-ui::trace-title>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <x-ui::code-block size="sm">
          <x-ui::code-block-content code="$ composer install
Done in 2.8s" wrap />
        </x-ui::code-block>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="compact-variant"
  :title="$c['examples']['compact-variant']['title']"
  :description="$c['examples']['compact-variant']['description'] ?? null"
  :note="$c['examples']['compact-variant']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid max-w-xl gap-4">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>
  </x-ui::trace>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-4">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>
  </x-ui::trace>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'trace',
  'title' => 'x-ui::trace',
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
