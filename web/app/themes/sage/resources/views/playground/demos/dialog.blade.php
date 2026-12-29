@php
$c = app(\App\Content\ContentRepository::class)->demo('dialog')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-dialog"
  :title="$c['examples']['basic-dialog']['title']"
  :description="$c['examples']['basic-dialog']['description'] ?? null"
  :note="$c['examples']['basic-dialog']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::dialog>
        <x-ui::dialog-trigger>Edit profile</x-ui::dialog-trigger>
        <x-ui::dialog-content>
          <x-ui::dialog-header>
            <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
            <x-ui::dialog-description>Make changes to your profile here. Click save when you are done.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <x-ui::input name="name" placeholder="Your name" value="Ada Lovelace" />
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Cancel</x-ui::dialog-close>
            <x-ui::button>Save changes</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog>
  <x-ui::dialog-trigger>Edit profile</x-ui::dialog-trigger>
  <x-ui::dialog-content>
    <x-ui::dialog-header>
      <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
      <x-ui::dialog-description>Make changes to your profile here. Click save when you are done.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <x-ui::input name="name" placeholder="Your name" value="Ada Lovelace" />
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Cancel</x-ui::dialog-close>
      <x-ui::button>Save changes</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="no-close-button-and-no-backdrop-close"
  :title="$c['examples']['no-close-button-and-no-backdrop-close']['title']"
  :description="$c['examples']['no-close-button-and-no-backdrop-close']['description'] ?? null"
  :note="$c['examples']['no-close-button-and-no-backdrop-close']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::dialog :close-on-backdrop="false">
        <x-ui::dialog-trigger>Open persistent dialog</x-ui::dialog-trigger>
        <x-ui::dialog-content :show-close="false">
          <x-ui::dialog-header>
            <x-ui::dialog-title>Terms of service</x-ui::dialog-title>
            <x-ui::dialog-description>This dialog does not close on backdrop click.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <p class="text-sm text-muted-foreground">Click Cancel or press Escape to close.</p>
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Cancel</x-ui::dialog-close>
            <x-ui::button x-on:click="hide()">Accept</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog :close-on-backdrop="false">
  <x-ui::dialog-trigger>Open persistent dialog</x-ui::dialog-trigger>
  <x-ui::dialog-content :show-close="false">
    <x-ui::dialog-header>
      <x-ui::dialog-title>Terms of service</x-ui::dialog-title>
      <x-ui::dialog-description>This dialog does not close on backdrop click.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <p class="text-sm text-muted-foreground">Click Cancel or press Escape to close.</p>
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Cancel</x-ui::dialog-close>
      <x-ui::button x-on:click="hide()">Accept</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="wider-dialog-with-scrolling-content"
  :title="$c['examples']['wider-dialog-with-scrolling-content']['title']"
  :description="$c['examples']['wider-dialog-with-scrolling-content']['description'] ?? null"
  :note="$c['examples']['wider-dialog-with-scrolling-content']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::dialog>
        <x-ui::dialog-trigger>Read changelog</x-ui::dialog-trigger>
        <x-ui::dialog-content class="sm:max-w-lg">
          <x-ui::dialog-header>
            <x-ui::dialog-title>Changelog</x-ui::dialog-title>
            <x-ui::dialog-description>Recent changes in this release.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <div class="max-h-64 space-y-3 overflow-y-auto pr-1 text-sm">
            <p><strong>Version 2.4.</strong> Added the new form components, improved keyboard support for sliders and fixed focus trapping in dialogs.</p>
            <p><strong>Version 2.3.</strong> Reworked the select menu with groups, labels and type-ahead.</p>
            <p><strong>Version 2.2.</strong> Added calendar, date picker and questionnaire components.</p>
            <p><strong>Version 2.1.</strong> Added tooltips, hover cards and popovers with Escape handling.</p>
            <p><strong>Version 2.0.</strong> New visual style based on rem tokens and full dark theme support.</p>
          </div>
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Close</x-ui::dialog-close>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog>
  <x-ui::dialog-trigger>Read changelog</x-ui::dialog-trigger>
  <x-ui::dialog-content class="sm:max-w-lg">
    <x-ui::dialog-header>
      <x-ui::dialog-title>Changelog</x-ui::dialog-title>
      <x-ui::dialog-description>Recent changes in this release.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <div class="max-h-64 space-y-3 overflow-y-auto pr-1 text-sm">
      <p>Long scrollable content goes here.</p>
    </div>
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Close</x-ui::dialog-close>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-close-button"
  :title="$c['examples']['custom-close-button']['title']"
  :description="$c['examples']['custom-close-button']['description'] ?? null"
  :note="$c['examples']['custom-close-button']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::dialog>
        <x-ui::dialog-trigger>Show details</x-ui::dialog-trigger>
        <x-ui::dialog-content>
          <x-ui::dialog-header>
            <x-ui::dialog-title>Delete draft</x-ui::dialog-title>
            <x-ui::dialog-description>This action cannot be undone.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <p class="text-sm text-muted-foreground">The draft and its comments will be removed permanently.</p>
          <x-ui::dialog-footer>
            <x-ui::dialog-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Keep draft</x-ui::dialog-close>
            <x-ui::button variant="destructive" x-on:click="hide()">Delete</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog>
  <x-ui::dialog-trigger>Show details</x-ui::dialog-trigger>
  <x-ui::dialog-content>
    <x-ui::dialog-header>
      <x-ui::dialog-title>Delete draft</x-ui::dialog-title>
      <x-ui::dialog-description>This action cannot be undone.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <p class="text-sm text-muted-foreground">The draft and its comments will be removed permanently.</p>
    <x-ui::dialog-footer>
      <x-ui::dialog-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Keep draft</x-ui::dialog-close>
      <x-ui::button variant="destructive" x-on:click="hide()">Delete</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'dialog',
  'title' => 'x-ui::dialog',
  'props' => [
    ['class', 'string', '—'],
    ['open', 'bool', 'false'],
    ['closeOnBackdrop', 'bool', 'true'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
