@php
$c = app(\App\Content\ContentRepository::class)->demo('sonner')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="toast-types"
  :title="$c['examples']['toast-types']['title']"
  :description="$c['examples']['toast-types']['description'] ?? null"
  :note="$c['examples']['toast-types']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-3">
        <x-ui::button variant="outline" x-on:click="toast('Default notification')">Default</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.success('Profile saved')">Success</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.error('Something went wrong', { description: 'Please try again.' })">Error</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.warning('Storage almost full')">Warning</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.info('New update available')">Info</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast.dismiss()">Clear all</x-ui::button>
      </div>
      <x-ui::sonner position="bottom-right" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sonner id="sonner-demo" position="bottom-right" />

<button x-on:click="toast('Default notification')">Default</button>
<button x-on:click="toast.success('Profile saved')">Success</button>
<button x-on:click="toast.error('Something went wrong', { description: 'Please try again.' })">Error</button>
<button x-on:click="toast.warning('Storage almost full')">Warning</button>
<button x-on:click="toast.info('New update available')">Info</button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="description-and-action"
  :title="$c['examples']['description-and-action']['title']"
  :description="$c['examples']['description-and-action']['description'] ?? null"
  :note="$c['examples']['description-and-action']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-3">
        <x-ui::button variant="outline" x-on:click="toast('File deleted', { description: 'The file can be restored for 30 seconds.', action: { label: 'Undo', onClick: () => toast.success('File restored') } })">Delete with undo</x-ui::button>
        <x-ui::button variant="outline" x-on:click="toast('Pinned notice', { description: 'Close it manually.', duration: 0 })">Persistent toast</x-ui::button>
        <x-ui::button variant="outline" x-on:click="(() => { const id = toast.loading('Uploading file...'); setTimeout(() => toast.success('Upload complete', { id, description: '3 files uploaded.' }), 1200); })()">Upload files</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button x-on:click="toast('File deleted', { description: 'The file can be restored for 30 seconds.', action: { label: 'Undo', onClick: () => toast.success('File restored') } })">Delete with undo</x-ui::button>
<x-ui::button x-on:click="toast('Pinned notice', { description: 'Close it manually.', duration: 0 })">Persistent toast</x-ui::button>
<x-ui::button x-on:click="(() => { const id = toast.loading('Uploading file...'); setTimeout(() => toast.success('Upload complete', { id, description: '3 files uploaded.' }), 1200); })()">Upload files</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold">{!! $c['prose']['h21'] !!}</h2>
    <div class="grid gap-4 md:grid-cols-2">
      <div class="rounded-lg border border-border p-4">
        <h3 class="font-medium">{!! $c['prose']['h31'] !!}</h3>
        <p class="mt-1 text-sm text-muted-foreground">{!! $c['prose']['p2'] !!}</p>
      </div>
      <div class="rounded-lg border border-border p-4">
        <h3 class="font-medium">{!! $c['prose']['h32'] !!}</h3>
        <p class="mt-1 text-sm text-muted-foreground">{!! $c['prose']['p3'] !!}</p>
      </div>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold">{!! $c['prose']['h22'] !!}</h2>
    <div class="space-y-3 text-sm text-muted-foreground">
      <p>{!! $c['prose']['p4'] !!}</p>
      <p>{!! $c['prose']['p5'] !!}</p>
      <p>{!! $c['prose']['p6'] !!}</p>
    </div>
  </section>

  @include('playground.partials.api', [
  'demo' => 'sonner',
  'title' => 'x-ui::sonner',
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