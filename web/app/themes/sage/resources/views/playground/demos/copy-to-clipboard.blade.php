@php
$c = app(\App\Content\ContentRepository::class)->demo('copy-to-clipboard');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::copy-to-clipboard text="Hello from Weblegko UI" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::copy-to-clipboard text="Hello from Weblegko UI" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'copy-to-clipboard',
  'title' => 'x-ui::copy-to-clipboard',
  'props' => [
    ['class', 'string', '—'],
    ['text', 'string', ''],
    ['target', 'string|null', 'null'],
    ['label', 'string', 'Copy'],
    ['copiedLabel', 'string', 'Copied'],
    ['errorLabel', 'string', 'Copy failed'],
    ['timeout', 'int', '1800'],
    ['showIcon', 'bool', 'true'],
    ['disabled', 'bool', 'false'],
    ['type', 'string', 'button'],
  ],
  'events' => [
    ['ui-copy', '{ text, success }'],
  ],
  'slots' => [
    ['—'],

  ],
])
</div>
