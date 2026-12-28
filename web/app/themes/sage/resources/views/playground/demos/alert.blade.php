@php
$c = app(\App\Content\ContentRepository::class)->demo('alert')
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
      <div class="grid max-w-xl gap-4">
        <x-ui::alert>
          <x-ui::icon name="info" />
          <x-ui::alert-title>Default alert</x-ui::alert-title>
          <x-ui::alert-description>This is the default variant. It uses the card surface and foreground text colour.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert variant="destructive">
          <x-ui::icon name="alert-circle" />
          <x-ui::alert-title>Destructive alert</x-ui::alert-title>
          <x-ui::alert-description>This variant is for errors and blocking warnings. The title, description and icon use the destructive colour.</x-ui::alert-description>
        </x-ui::alert>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert>
  <x-ui::icon name="info" />
  <x-ui::alert-title>Default alert</x-ui::alert-title>
  <x-ui::alert-description>This is the default variant. It uses the card surface and foreground text colour.</x-ui::alert-description>
</x-ui::alert>

<x-ui::alert variant="destructive">
  <x-ui::icon name="alert-circle" />
  <x-ui::alert-title>Destructive alert</x-ui::alert-title>
  <x-ui::alert-description>This variant is for errors and blocking warnings. The title, description and icon use the destructive colour.</x-ui::alert-description>
</x-ui::alert>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="dismissible-alert"
  :title="$c['examples']['dismissible-alert']['title']"
  :description="$c['examples']['dismissible-alert']['description'] ?? null"
  :note="$c['examples']['dismissible-alert']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-xl" x-data="{ shown: true }">
        <template x-if="shown">
          <x-ui::alert dismissible x-on:ui-alert-dismiss="shown = false">
            <x-ui::icon name="bell" />
            <x-ui::alert-title>Heads up!</x-ui::alert-title>
            <x-ui::alert-description>You can add components to your app using the CLI.</x-ui::alert-description>
          </x-ui::alert>
        </template>
        <x-ui::button variant="outline" size="sm" class="mt-3" x-show="!shown" x-on:click="shown = true">Show alert again</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ shown: true }">
  <template x-if="shown">
    <x-ui::alert dismissible x-on:ui-alert-dismiss="shown = false">
      <x-ui::icon name="bell" />
      <x-ui::alert-title>Heads up!</x-ui::alert-title>
      <x-ui::alert-description>You can add components to your app using the CLI.</x-ui::alert-description>
    </x-ui::alert>
  </template>
  <x-ui::button variant="outline" size="sm" x-show="!shown" x-on:click="shown = true">Show alert again</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="multiple-independent-alerts"
  :title="$c['examples']['multiple-independent-alerts']['title']"
  :description="$c['examples']['multiple-independent-alerts']['description'] ?? null"
  :note="$c['examples']['multiple-independent-alerts']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-3 max-w-xl" x-data="{ info: true, success: true, error: true, reset() { this.info = true; this.success = true; this.error = true; } }">
        <template x-if="info">
          <x-ui::alert dismissible x-on:ui-alert-dismiss="info = false">
            <x-ui::icon name="info" />
            <x-ui::alert-title>Information</x-ui::alert-title>
            <x-ui::alert-description>This alert can be closed independently.</x-ui::alert-description>
          </x-ui::alert>
        </template>

        <template x-if="success">
          <x-ui::alert dismissible x-on:ui-alert-dismiss="success = false">
            <x-ui::icon name="check" />
            <x-ui::alert-title>Success</x-ui::alert-title>
            <x-ui::alert-description>This alert can also be closed independently.</x-ui::alert-description>
          </x-ui::alert>
        </template>

        <template x-if="error">
          <x-ui::alert variant="destructive" dismissible x-on:ui-alert-dismiss="error = false">
            <x-ui::icon name="alert-circle" />
            <x-ui::alert-title>Error</x-ui::alert-title>
            <x-ui::alert-description>This destructive alert can be closed independently too.</x-ui::alert-description>
          </x-ui::alert>
        </template>

        <x-ui::button variant="outline" size="sm" x-show="!info || !success || !error" x-on:click="reset()">Show all alerts again</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ info: true, success: true, error: true, reset() { this.info = true; this.success = true; this.error = true; } }">
  <template x-if="info">
    <x-ui::alert dismissible x-on:ui-alert-dismiss="info = false">
      <x-ui::icon name="info" />
      <x-ui::alert-title>Information</x-ui::alert-title>
      <x-ui::alert-description>This alert can be closed independently.</x-ui::alert-description>
    </x-ui::alert>
  </template>

  <template x-if="success">
    <x-ui::alert dismissible x-on:ui-alert-dismiss="success = false">
      <x-ui::icon name="check" />
      <x-ui::alert-title>Success</x-ui::alert-title>
      <x-ui::alert-description>This alert can also be closed independently.</x-ui::alert-description>
    </x-ui::alert>
  </template>

  <template x-if="error">
    <x-ui::alert variant="destructive" dismissible x-on:ui-alert-dismiss="error = false">
      <x-ui::icon name="alert-circle" />
      <x-ui::alert-title>Error</x-ui::alert-title>
      <x-ui::alert-description>This destructive alert can be closed independently too.</x-ui::alert-description>
    </x-ui::alert>
  </template>

  <x-ui::button variant="outline" size="sm" x-show="!info || !success || !error" x-on:click="reset()">Show all alerts again</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="dynamic-content"
  :title="$c['examples']['dynamic-content']['title']"
  :description="$c['examples']['dynamic-content']['description'] ?? null"
  :note="$c['examples']['dynamic-content']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-4 max-w-xl" x-data="{ mode: 'info' }">
        <div class="flex flex-wrap gap-2">
          <x-ui::button variant="outline" size="sm" x-on:click="mode = 'info'">Informational</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="mode = 'success'">Success</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="mode = 'warning'">Warning</x-ui::button>
          <x-ui::button variant="destructive" size="sm" x-on:click="mode = 'error'">Error</x-ui::button>
        </div>

        <x-ui::alert x-show="mode === 'info'">
          <x-ui::icon name="info" />
          <x-ui::alert-title>Information</x-ui::alert-title>
          <x-ui::alert-description>There is a new version of the application available.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert x-show="mode === 'success'">
          <x-ui::icon name="check" />
          <x-ui::alert-title>Success</x-ui::alert-title>
          <x-ui::alert-description>Your changes were saved successfully.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert x-show="mode === 'warning'">
          <x-ui::icon name="triangle-alert" />
          <x-ui::alert-title>Warning</x-ui::alert-title>
          <x-ui::alert-description>Your storage is almost full. Free some space soon.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert variant="destructive" x-show="mode === 'error'">
          <x-ui::icon name="alert-circle" />
          <x-ui::alert-title>Error</x-ui::alert-title>
          <x-ui::alert-description>Your session has expired. Please log in again.</x-ui::alert-description>
        </x-ui::alert>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ mode: 'info' }">
  <div class="flex flex-wrap gap-2">
    <x-ui::button variant="outline" size="sm" x-on:click="mode = 'info'">Informational</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="mode = 'success'">Success</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="mode = 'warning'">Warning</x-ui::button>
    <x-ui::button variant="destructive" size="sm" x-on:click="mode = 'error'">Error</x-ui::button>
  </div>

  <x-ui::alert x-show="mode === 'info'">
    <x-ui::icon name="info" />
    <x-ui::alert-title>Information</x-ui::alert-title>
    <x-ui::alert-description>There is a new version of the application available.</x-ui::alert-description>
  </x-ui::alert>

  <x-ui::alert x-show="mode === 'success'">
    <x-ui::icon name="check" />
    <x-ui::alert-title>Success</x-ui::alert-title>
    <x-ui::alert-description>Your changes were saved successfully.</x-ui::alert-description>
  </x-ui::alert>

  <x-ui::alert x-show="mode === 'warning'">
    <x-ui::icon name="triangle-alert" />
    <x-ui::alert-title>Warning</x-ui::alert-title>
    <x-ui::alert-description>Your storage is almost full. Free some space soon.</x-ui::alert-description>
  </x-ui::alert>

  <x-ui::alert variant="destructive" x-show="mode === 'error'">
    <x-ui::icon name="alert-circle" />
    <x-ui::alert-title>Error</x-ui::alert-title>
    <x-ui::alert-description>Your session has expired. Please log in again.</x-ui::alert-description>
  </x-ui::alert>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="practical-scenarios"
  :title="$c['examples']['practical-scenarios']['title']"
  :description="$c['examples']['practical-scenarios']['description'] ?? null"
  :note="$c['examples']['practical-scenarios']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-4 max-w-xl">
        <x-ui::alert>
          <x-ui::icon name="check" />
          <x-ui::alert-title>Changes saved</x-ui::alert-title>
          <x-ui::alert-description>Your profile was updated successfully.</x-ui::alert-description>
          <x-ui::alert-action><x-ui::button size="sm" variant="outline">View</x-ui::button></x-ui::alert-action>
        </x-ui::alert>

        <x-ui::alert variant="destructive">
          <x-ui::icon name="alert-circle" />
          <x-ui::alert-title>Could not save changes</x-ui::alert-title>
          <x-ui::alert-description>Check your connection and try again.</x-ui::alert-description>
          <x-ui::alert-action><x-ui::button size="sm" variant="outline">Retry</x-ui::button></x-ui::alert-action>
        </x-ui::alert>

        <x-ui::alert>
          <x-ui::icon name="triangle-alert" />
          <x-ui::alert-title>Confirm this action</x-ui::alert-title>
          <x-ui::alert-description>Deleting this item cannot be undone. Continue only if you are sure.</x-ui::alert-description>
          <x-ui::alert-action>
            <div class="flex gap-2">
              <x-ui::button size="sm" variant="outline">Cancel</x-ui::button>
              <x-ui::button size="sm" variant="destructive">Delete</x-ui::button>
            </div>
          </x-ui::alert-action>
        </x-ui::alert>

        <x-ui::alert>
          <x-ui::icon name="info" />
          <x-ui::alert-title>Important information</x-ui::alert-title>
          <x-ui::alert-description>Scheduled maintenance will take place on Sunday from 02:00 to 04:00. Read the <a href="#alert-demo">maintenance notes</a> for details.</x-ui::alert-description>
        </x-ui::alert>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert>
  <x-ui::icon name="check" />
  <x-ui::alert-title>Changes saved</x-ui::alert-title>
  <x-ui::alert-description>Your profile was updated successfully.</x-ui::alert-description>
  <x-ui::alert-action><x-ui::button size="sm" variant="outline">View</x-ui::button></x-ui::alert-action>
</x-ui::alert>

<x-ui::alert variant="destructive">
  <x-ui::icon name="alert-circle" />
  <x-ui::alert-title>Could not save changes</x-ui::alert-title>
  <x-ui::alert-description>Check your connection and try again.</x-ui::alert-description>
  <x-ui::alert-action><x-ui::button size="sm" variant="outline">Retry</x-ui::button></x-ui::alert-action>
</x-ui::alert>

<x-ui::alert>
  <x-ui::icon name="triangle-alert" />
  <x-ui::alert-title>Confirm this action</x-ui::alert-title>
  <x-ui::alert-description>Deleting this item cannot be undone. Continue only if you are sure.</x-ui::alert-description>
  <x-ui::alert-action>
    <div class="flex gap-2">
      <x-ui::button size="sm" variant="outline">Cancel</x-ui::button>
      <x-ui::button size="sm" variant="destructive">Delete</x-ui::button>
    </div>
  </x-ui::alert-action>
</x-ui::alert>

<x-ui::alert>
  <x-ui::icon name="info" />
  <x-ui::alert-title>Important information</x-ui::alert-title>
  <x-ui::alert-description>Scheduled maintenance will take place on Sunday from 02:00 to 04:00. Read the <a href="#alert-demo">maintenance notes</a> for details.</x-ui::alert-description>
</x-ui::alert>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'alert',
  'title' => 'x-ui::alert',
  'props' => [
    ['variant', 'string', 'default'],
    ['dismissible', 'bool', 'false'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-alert-dismiss', '{ open: false }'],
    ['ui-alert-change', '{ open: boolean }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>