@php
$c = app(\App\Content\ContentRepository::class)->demo('button')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="variants"
  :title="$c['examples']['variants']['title']"
  :description="$c['examples']['variants']['description'] ?? null"
  :note="$c['examples']['variants']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button>Default</x-ui::button>
        <x-ui::button variant="secondary">Secondary</x-ui::button>
        <x-ui::button variant="destructive">Destructive</x-ui::button>
        <x-ui::button variant="outline">Outline</x-ui::button>
        <x-ui::button variant="ghost">Ghost</x-ui::button>
        <x-ui::button variant="link">Link</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button>Default</x-ui::button>
<x-ui::button variant="secondary">Secondary</x-ui::button>
<x-ui::button variant="destructive">Destructive</x-ui::button>
<x-ui::button variant="outline">Outline</x-ui::button>
<x-ui::button variant="ghost">Ghost</x-ui::button>
<x-ui::button variant="link">Link</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sizes"
  :title="$c['examples']['sizes']['title']"
  :description="$c['examples']['sizes']['description'] ?? null"
  :note="$c['examples']['sizes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button size="xs">Extra small</x-ui::button>
        <x-ui::button size="sm">Small</x-ui::button>
        <x-ui::button>Default</x-ui::button>
        <x-ui::button size="lg">Large</x-ui::button>
        <x-ui::button size="icon" aria-label="Add"><x-ui::icon name="plus" /></x-ui::button>
        <x-ui::button size="icon-xs" aria-label="Add small"><x-ui::icon name="plus" /></x-ui::button>
        <x-ui::button size="icon-sm" aria-label="Add medium"><x-ui::icon name="plus" /></x-ui::button>
        <x-ui::button size="icon-lg" aria-label="Add large"><x-ui::icon name="plus" /></x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button size="xs">Extra small</x-ui::button>
<x-ui::button size="sm">Small</x-ui::button>
<x-ui::button>Default</x-ui::button>
<x-ui::button size="lg">Large</x-ui::button>
<x-ui::button size="icon" aria-label="Add"><x-ui::icon name="plus" /></x-ui::button>
<x-ui::button size="icon-xs" aria-label="Add small"><x-ui::icon name="plus" /></x-ui::button>
<x-ui::button size="icon-sm" aria-label="Add medium"><x-ui::icon name="plus" /></x-ui::button>
<x-ui::button size="icon-lg" aria-label="Add large"><x-ui::icon name="plus" /></x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="with-icons"
  :title="$c['examples']['with-icons']['title']"
  :description="$c['examples']['with-icons']['description'] ?? null"
  :note="$c['examples']['with-icons']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button><x-ui::icon name="plus" data-icon="inline-start" /> New project</x-ui::button>
        <x-ui::button variant="outline"><x-ui::icon name="mail" data-icon="inline-start" /> Send email</x-ui::button>
        <x-ui::button variant="outline">Continue <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
        <x-ui::button size="sm" variant="ghost"><x-ui::icon name="trash" data-icon="inline-start" /> Delete</x-ui::button>
        <x-ui::button size="icon" variant="outline" aria-label="Search"><x-ui::icon name="search" /></x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button><x-ui::icon name="plus" data-icon="inline-start" /> New project</x-ui::button>
<x-ui::button variant="outline"><x-ui::icon name="mail" data-icon="inline-start" /> Send email</x-ui::button>
<x-ui::button variant="outline">Continue <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
<x-ui::button size="sm" variant="ghost"><x-ui::icon name="trash" data-icon="inline-start" /> Delete</x-ui::button>
<x-ui::button size="icon" variant="outline" aria-label="Search"><x-ui::icon name="search" /></x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="states"
  :title="$c['examples']['states']['title']"
  :description="$c['examples']['states']['description'] ?? null"
  :note="$c['examples']['states']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button disabled>Disabled</x-ui::button>
        <x-ui::button variant="outline" disabled>Disabled outline</x-ui::button>
        <x-ui::button disabled aria-busy="true"><x-ui::spinner class="size-4" /> Saving...</x-ui::button>
        <x-ui::button variant="destructive" aria-invalid="true">Invalid</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button disabled>Disabled</x-ui::button>
<x-ui::button variant="outline" disabled>Disabled outline</x-ui::button>
<x-ui::button disabled aria-busy="true"><x-ui::spinner class="size-4" /> Saving...</x-ui::button>
<x-ui::button variant="destructive" aria-invalid="true">Invalid</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="interactive-loading-example"
  :title="$c['examples']['interactive-loading-example']['title']"
  :description="$c['examples']['interactive-loading-example']['description'] ?? null"
  :note="$c['examples']['interactive-loading-example']['note'] ?? null"
>
    <x-slot:preview>
      <div x-data="{ loading: false }">
        <x-ui::button x-on:click="if (!loading) { loading = true; setTimeout(() => loading = false, 1000) }" x-bind:disabled="loading" x-bind:aria-busy="loading ? 'true' : 'false'">
          <x-ui::spinner class="size-4" x-show="loading" />
          <span x-text="loading ? 'Saving...' : 'Save changes'">Save changes</span>
        </x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ loading: false }">
  <x-ui::button x-on:click="if (!loading) { loading = true; setTimeout(() => loading = false, 1000) }" x-bind:disabled="loading" x-bind:aria-busy="loading ? 'true' : 'false'">
    <x-ui::spinner class="size-4" x-show="loading" />
    <span x-text="loading ? 'Saving...' : 'Save changes'">Save changes</span>
  </x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="link-button"
  :title="$c['examples']['link-button']['title']"
  :description="$c['examples']['link-button']['description'] ?? null"
  :note="$c['examples']['link-button']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button href="#example" variant="outline">Read the guide</x-ui::button>
        <x-ui::button href="https://example.com" target="_blank" rel="noopener noreferrer">External link <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
        <x-ui::button as="a" href="#example" variant="link">Link style</x-ui::button>
        <x-ui::button href="#example" aria-disabled="true" tabindex="-1">Disabled link</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button href="#example" variant="outline">Read the guide</x-ui::button>
<x-ui::button href="https://example.com" target="_blank" rel="noopener noreferrer">External link <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
<x-ui::button as="a" href="#example" variant="link">Link style</x-ui::button>
<x-ui::button href="#example" aria-disabled="true" tabindex="-1">Disabled link</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="in-forms-and-custom-classes"
  :title="$c['examples']['in-forms-and-custom-classes']['title']"
  :description="$c['examples']['in-forms-and-custom-classes']['description'] ?? null"
  :note="$c['examples']['in-forms-and-custom-classes']['note'] ?? null"
>
    <x-slot:preview>
      <form class="grid max-w-md gap-4" x-data="{ submitted: false }" x-on:submit.prevent="submitted = true">
        <div class="grid gap-2">
          <x-ui::label for="demo-button-email">Email</x-ui::label>
          <x-ui::input id="demo-button-email" type="email" name="email" placeholder="you@example.com" required />
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::button type="submit">Subscribe</x-ui::button>
          <x-ui::button type="reset" variant="outline">Reset</x-ui::button>
          <x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">Custom class</x-ui::button>
        </div>
        <p class="text-sm text-emerald-600 dark:text-emerald-400" x-show="submitted" x-cloak>Form submitted.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-md gap-4" x-data="{ submitted: false }" x-on:submit.prevent="submitted = true">
  <div class="grid gap-2">
    <x-ui::label for="demo-button-email">Email</x-ui::label>
    <x-ui::input id="demo-button-email" type="email" name="email" placeholder="you@example.com" required />
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <x-ui::button type="submit">Subscribe</x-ui::button>
    <x-ui::button type="reset" variant="outline">Reset</x-ui::button>
    <x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">Custom class</x-ui::button>
  </div>
  <p class="text-sm text-emerald-600 dark:text-emerald-400" x-show="submitted" x-cloak>Form submitted.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="button-group-composition"
  :title="$c['examples']['button-group-composition']['title']"
  :description="$c['examples']['button-group-composition']['description'] ?? null"
  :note="$c['examples']['button-group-composition']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Back</x-ui::button>
          <x-ui::button variant="outline">Next</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline"><x-ui::icon name="bold" /></x-ui::button>
          <x-ui::button variant="outline"><x-ui::icon name="italic" /></x-ui::button>
          <x-ui::button variant="outline"><x-ui::icon name="underline" /></x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button>Save</x-ui::button>
          <x-ui::button variant="outline"><x-ui::icon name="chevron-down" /></x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Back</x-ui::button>
  <x-ui::button variant="outline">Next</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline"><x-ui::icon name="bold" /></x-ui::button>
  <x-ui::button variant="outline"><x-ui::icon name="italic" /></x-ui::button>
  <x-ui::button variant="outline"><x-ui::icon name="underline" /></x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button>Save</x-ui::button>
  <x-ui::button variant="outline"><x-ui::icon name="chevron-down" /></x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'button',
  'title' => 'x-ui::button',
  'props' => [
    ['class', 'string', '—'],
    ['variant', 'string', 'default'],
    ['size', 'string', 'default'],
    ['type', 'string', 'button'],
    ['href', 'string|null', 'null'],
    ['as', 'string|null', 'null'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
