@php
$c = app(\App\Content\ContentRepository::class)->demo('toast')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="showing-a-toast"
  :title="$c['examples']['showing-a-toast']['title']"
  :description="$c['examples']['showing-a-toast']['description'] ?? null"
  :note="$c['examples']['showing-a-toast']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-3">
        <x-ui::button variant="outline" x-on:click="toast('Event has been created', { description: 'Monday, January 3rd at 6:00pm' })">Show toast</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.success('Profile saved')">Success</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap gap-3">
  <x-ui::button variant="outline" x-on:click="toast('Event has been created', { description: 'Monday, January 3rd at 6:00pm' })">Show toast</x-ui::button>
  <x-ui::button variant="outline" x-on:click="toast.success('Profile saved')">Success</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="toaster-alias"
  :title="$c['examples']['toaster-alias']['title']"
  :description="$c['examples']['toaster-alias']['description'] ?? null"
  :note="$c['examples']['toaster-alias']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-3">
        <x-ui::button variant="outline" x-on:click="toast.info('New update available', { description: 'Reload to get the latest version.' })">Show info toast</x-ui::button>
      </div>
      <x-ui::toaster />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap gap-3">
  <x-ui::button variant="outline" x-on:click="toast.info('New update available', { description: 'Reload to get the latest version.' })">Show info toast</x-ui::button>
</div>
<x-ui::toaster />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="types-actions-and-dismissal"
  :title="$c['examples']['types-actions-and-dismissal']['title']"
  :description="$c['examples']['types-actions-and-dismissal']['description'] ?? null"
  :note="$c['examples']['types-actions-and-dismissal']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-3">
        <x-ui::button variant="outline" x-on:click="toast.error('Something went wrong', { description: 'Please try again.' })">Error</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.warning('Storage almost full')">Warning</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast('File deleted', { id: 'deleted', action: { label: 'Undo', onClick: () => toast.success('Restored') } })">With action</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.dismiss('deleted')">Dismiss one</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.dismiss()">Dismiss all</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap gap-3">
  <x-ui::button variant="outline" x-on:click="toast.error('Something went wrong', { description: 'Please try again.' })">Error</x-ui::button>
  <x-ui::button variant="outline" x-on:click="toast.warning('Storage almost full')">Warning</x-ui::button>
  <x-ui::button variant="outline" x-on:click="toast('File deleted', { id: 'deleted', action: { label: 'Undo', onClick: () => toast.success('Restored') } })">With action</x-ui::button>
  <x-ui::button variant="outline" x-on:click="toast.dismiss('deleted')">Dismiss one</x-ui::button>
  <x-ui::button variant="outline" x-on:click="toast.dismiss()">Dismiss all</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="loading-toast-updated-by-id"
  :title="$c['examples']['loading-toast-updated-by-id']['title']"
  :description="$c['examples']['loading-toast-updated-by-id']['description'] ?? null"
  :note="$c['examples']['loading-toast-updated-by-id']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-3">
        <x-ui::button variant="outline" x-on:click="(() => { const id = toast.loading('Uploading file...'); setTimeout(() => toast.success('Upload complete', { id, description: '3 files uploaded.' }), 1200); })()">Upload files</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap gap-3">
  <x-ui::button variant="outline" x-on:click="(() => { const id = toast.loading('Uploading file...'); setTimeout(() => toast.success('Upload complete', { id, description: '3 files uploaded.' }), 1200); })()">Upload files</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'toast',
  'title' => 'x-ui::sonner (alias x-ui::toaster)',
  'props' => [
    ['position', 'string', 'bottom-right'],
    ['duration', 'int', '4000'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>
