@php
$c = app(\App\Content\ContentRepository::class)->demo('alert-dialog')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="confirm-deletion"
  :title="$c['examples']['confirm-deletion']['title']"
  :description="$c['examples']['confirm-deletion']['description'] ?? null"
  :note="$c['examples']['confirm-deletion']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::alert-dialog>
        <x-ui::alert-dialog-trigger>Delete project</x-ui::alert-dialog-trigger>
        <x-ui::alert-dialog-content>
          <x-ui::alert-dialog-header>
            <x-ui::alert-dialog-title>Are you absolutely sure?</x-ui::alert-dialog-title>
            <x-ui::alert-dialog-description>This action cannot be undone. This will permanently delete the project and remove all data from our servers.</x-ui::alert-dialog-description>
          </x-ui::alert-dialog-header>
          <x-ui::alert-dialog-footer>
            <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
            <x-ui::alert-dialog-action>Delete project</x-ui::alert-dialog-action>
          </x-ui::alert-dialog-footer>
        </x-ui::alert-dialog-content>
      </x-ui::alert-dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert-dialog>
  <x-ui::alert-dialog-trigger>Delete project</x-ui::alert-dialog-trigger>
  <x-ui::alert-dialog-content>
    <x-ui::alert-dialog-header>
      <x-ui::alert-dialog-title>Are you absolutely sure?</x-ui::alert-dialog-title>
      <x-ui::alert-dialog-description>This action cannot be undone. This will permanently delete the project and remove all data from our servers.</x-ui::alert-dialog-description>
    </x-ui::alert-dialog-header>
    <x-ui::alert-dialog-footer>
      <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
      <x-ui::alert-dialog-action>Delete project</x-ui::alert-dialog-action>
    </x-ui::alert-dialog-footer>
  </x-ui::alert-dialog-content>
</x-ui::alert-dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="small-dialog-and-custom-actions"
  :title="$c['examples']['small-dialog-and-custom-actions']['title']"
  :description="$c['examples']['small-dialog-and-custom-actions']['description'] ?? null"
  :note="$c['examples']['small-dialog-and-custom-actions']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::alert-dialog>
        <x-ui::alert-dialog-trigger>Discard changes</x-ui::alert-dialog-trigger>
        <x-ui::alert-dialog-content size="sm">
          <x-ui::alert-dialog-header>
            <x-ui::alert-dialog-title>Discard unsaved changes?</x-ui::alert-dialog-title>
            <x-ui::alert-dialog-description>Your edits will be lost if you leave this page.</x-ui::alert-dialog-description>
          </x-ui::alert-dialog-header>
          <x-ui::alert-dialog-footer>
            <x-ui::alert-dialog-cancel>Stay here</x-ui::alert-dialog-cancel>
            <x-ui::alert-dialog-action class="bg-destructive text-white hover:bg-destructive/90">Discard</x-ui::alert-dialog-action>
          </x-ui::alert-dialog-footer>
        </x-ui::alert-dialog-content>
      </x-ui::alert-dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert-dialog>
  <x-ui::alert-dialog-trigger>Discard changes</x-ui::alert-dialog-trigger>
  <x-ui::alert-dialog-content size="sm">
    <x-ui::alert-dialog-header>
      <x-ui::alert-dialog-title>Discard unsaved changes?</x-ui::alert-dialog-title>
      <x-ui::alert-dialog-description>Your edits will be lost if you leave this page.</x-ui::alert-dialog-description>
    </x-ui::alert-dialog-header>
    <x-ui::alert-dialog-footer>
      <x-ui::alert-dialog-cancel>Stay here</x-ui::alert-dialog-cancel>
      <x-ui::alert-dialog-action class="bg-destructive text-white hover:bg-destructive/90">Discard</x-ui::alert-dialog-action>
    </x-ui::alert-dialog-footer>
  </x-ui::alert-dialog-content>
</x-ui::alert-dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="keep-the-dialog-open-on-action"
  :title="$c['examples']['keep-the-dialog-open-on-action']['title']"
  :description="$c['examples']['keep-the-dialog-open-on-action']['description'] ?? null"
  :note="$c['examples']['keep-the-dialog-open-on-action']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::alert-dialog>
        <x-ui::alert-dialog-trigger>Show async confirmation</x-ui::alert-dialog-trigger>
        <x-ui::alert-dialog-content>
          <x-ui::alert-dialog-header>
            <x-ui::alert-dialog-title>Publish this version?</x-ui::alert-dialog-title>
            <x-ui::alert-dialog-description>Visitors will see it immediately after publishing.</x-ui::alert-dialog-description>
          </x-ui::alert-dialog-header>
          <x-ui::alert-dialog-footer>
            <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
            <x-ui::alert-dialog-action :close="false" x-on:click="hide()">Publish now</x-ui::alert-dialog-action>
          </x-ui::alert-dialog-footer>
        </x-ui::alert-dialog-content>
      </x-ui::alert-dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert-dialog>
  <x-ui::alert-dialog-trigger>Show async confirmation</x-ui::alert-dialog-trigger>
  <x-ui::alert-dialog-content>
    <x-ui::alert-dialog-header>
      <x-ui::alert-dialog-title>Publish this version?</x-ui::alert-dialog-title>
      <x-ui::alert-dialog-description>Visitors will see it immediately after publishing.</x-ui::alert-dialog-description>
    </x-ui::alert-dialog-header>
    <x-ui::alert-dialog-footer>
      <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
      <x-ui::alert-dialog-action :close="false" x-on:click="hide()">Publish now</x-ui::alert-dialog-action>
    </x-ui::alert-dialog-footer>
  </x-ui::alert-dialog-content>
</x-ui::alert-dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'alert-dialog',
  'title' => 'x-ui::alert-dialog',
  'props' => [
    ['class', 'string', '—'],
    ['open', 'bool', 'false'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
