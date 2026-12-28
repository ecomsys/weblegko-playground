@php
$c = app(\App\Content\ContentRepository::class)->demo('label')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-label"
  :title="$c['examples']['basic-label']['title']"
  :description="$c['examples']['basic-label']['description'] ?? null"
  :note="$c['examples']['basic-label']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-2">
        <x-ui::label for="demo-label-email">Email address</x-ui::label>
        <x-ui::input id="demo-label-email" type="email" placeholder="you@example.com" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::label for="demo-label-email">Email address</x-ui::label>
<x-ui::input id="demo-label-email" type="email" placeholder="you@example.com" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="with-checkbox-and-switch"
  :title="$c['examples']['with-checkbox-and-switch']['title']"
  :description="$c['examples']['with-checkbox-and-switch']['description'] ?? null"
  :note="$c['examples']['with-checkbox-and-switch']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-label-check" checked />
          <x-ui::label for="demo-label-check">Accept the terms</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-label-switch" checked />
          <x-ui::label for="demo-label-switch">Enable notifications</x-ui::label>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-2">
  <x-ui::checkbox id="demo-label-check" checked />
  <x-ui::label for="demo-label-check">Accept the terms</x-ui::label>
</div>

<div class="flex items-center gap-2">
  <x-ui::switch id="demo-label-switch" checked />
  <x-ui::label for="demo-label-switch">Enable notifications</x-ui::label>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="required-marker-and-extra-text"
  :title="$c['examples']['required-marker-and-extra-text']['title']"
  :description="$c['examples']['required-marker-and-extra-text']['description'] ?? null"
  :note="$c['examples']['required-marker-and-extra-text']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-2">
        <div class="flex items-center justify-between gap-2">
          <x-ui::label for="demo-label-pass">Password</x-ui::label>
          <a href="#example" class="text-xs text-muted-foreground underline-offset-4 hover:text-foreground hover:underline">Forgot password?</a>
        </div>
        <x-ui::input id="demo-label-pass" type="password" placeholder="At least 8 characters" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center justify-between gap-2">
  <x-ui::label for="demo-label-pass">Password</x-ui::label>
  <a href="#example" class="text-xs text-muted-foreground underline-offset-4 hover:text-foreground hover:underline">Forgot password?</a>
</div>
<x-ui::input id="demo-label-pass" type="password" placeholder="At least 8 characters" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-with-field"
  :title="$c['examples']['disabled-with-field']['title']"
  :description="$c['examples']['disabled-with-field']['description'] ?? null"
  :note="$c['examples']['disabled-with-field']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::field data-disabled="true" class="max-w-sm">
        <x-ui::field-label for="demo-label-disabled">Workspace name</x-ui::field-label>
        <x-ui::input id="demo-label-disabled" value="Acme Inc." disabled />
        <x-ui::field-description>Workspace names cannot be changed.</x-ui::field-description>
      </x-ui::field>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field data-disabled="true" class="max-w-sm">
  <x-ui::field-label for="demo-label-disabled">Workspace name</x-ui::field-label>
  <x-ui::input id="demo-label-disabled" value="Acme Inc." disabled />
  <x-ui::field-description>Workspace names cannot be changed.</x-ui::field-description>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-classes"
  :title="$c['examples']['custom-classes']['title']"
  :description="$c['examples']['custom-classes']['description'] ?? null"
  :note="$c['examples']['custom-classes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-4">
        <div class="grid gap-2">
          <x-ui::label for="demo-label-caps" class="text-xs tracking-wide text-muted-foreground uppercase">Project name</x-ui::label>
          <x-ui::input id="demo-label-caps" placeholder="weblegko-ui" />
        </div>
        <div class="grid gap-2">
          <x-ui::label for="demo-label-icon" class="gap-1.5 text-muted-foreground"><x-ui::icon name="bell" class="size-3.5" /> Alert email</x-ui::label>
          <x-ui::input id="demo-label-icon" type="email" placeholder="alerts@example.com" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::label for="demo-label-caps" class="text-xs tracking-wide text-muted-foreground uppercase">Project name</x-ui::label>
<x-ui::input id="demo-label-caps" placeholder="weblegko-ui" />

<x-ui::label for="demo-label-icon" class="gap-1.5 text-muted-foreground"><x-ui::icon name="bell" class="size-3.5" /> Alert email</x-ui::label>
<x-ui::input id="demo-label-icon" type="email" placeholder="alerts@example.com" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'label',
  'title' => 'x-ui::label',
  'props' => [
    ['for', 'string', '—'],
    ['class', 'string', '—'],
    ['other attributes', 'attributes', '—'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
