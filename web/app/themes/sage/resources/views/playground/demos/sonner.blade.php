<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Sonner shows short toast notifications in a corner of the viewport. Render one Sonner container in your layout and call toast() from Alpine or any script. New toasts are added to the top of the list; each one keeps its own timer and can be closed manually.
  </p>

  <x-playground.example
    title="Toast types"
    description="Each button adds one toast. Types set the icon and colour."
    note="Click the buttons one by one to build the list. Toasts appear at the top and older ones move down.">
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
    title="Description and action"
    description="A toast can carry a description and an action button. Set duration to 0 to keep it open until it is dismissed."
    note="Updating a toast by id replaces its content and restarts the timer. Loading toasts never auto-dismiss.">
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
    <h2 class="text-lg font-semibold">Concepts</h2>
    <div class="grid gap-4 md:grid-cols-2">
      <div class="rounded-lg border border-border p-4">
        <h3 class="font-medium">Sonner</h3>
        <p class="mt-1 text-sm text-muted-foreground">The component that renders the fixed notification container.</p>
      </div>
      <div class="rounded-lg border border-border p-4">
        <h3 class="font-medium">Toast</h3>
        <p class="mt-1 text-sm text-muted-foreground">One notification created by toast(). It has its own timer and state.</p>
      </div>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold">Usage</h2>
    <div class="space-y-3 text-sm text-muted-foreground">
      <p>Call <code>toast(message, options)</code> from Alpine expressions or plain JavaScript. Shorthand helpers set the type: <code>toast.success</code>, <code>toast.error</code>, <code>toast.warning</code>, <code>toast.info</code>, <code>toast.loading</code>.</p>
      <p>Options: <code>id</code> (update an existing toast), <code>description</code>, <code>type</code> or <code>variant</code>, <code>duration</code> (ms; 0 keeps it open), <code>action</code> (<code>{ label, onClick }</code>).</p>
      <p>Dismiss one toast with <code>toast.dismiss(id)</code>. Dismiss all with <code>toast.dismiss()</code>. Loading toasts never auto-dismiss.</p>
    </div>
  </section>

  @include('playground.partials.api', [
    'title' => 'x-ui::sonner',
    'description' => 'fixed toast container driven by the toast() helper.',
    'props' => [
      ['position', 'string', "bottom-right", "top-left, top-center, top-right, bottom-left, bottom-center or bottom-right."],
      ['duration', 'int', "4000", "Default auto-dismiss time in milliseconds. 0 keeps toasts open; loading toasts never auto-dismiss."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p class=\"font-medium text-foreground\">JavaScript API</p>
      <ul class=\"mt-2 list-disc list-inside space-y-1\">
        <li><code>toast(message, options)</code> — shows a toast and returns its id. Available globally as <code>window.toast</code> and as the Alpine magic <code>$toast</code>.</li>
        <li><code>toast.success / error / warning / info / loading(message, options)</code> — shorthand helpers that set the type and icon.</li>
        <li><code>toast.dismiss(id?)</code> — dismiss one toast by id, or all toasts when called without an argument.</li>
      </ul>
      <p class=\"mt-2\">Each toast is a <code>role=&quot;status&quot;</code> element with <code>aria-live=&quot;polite&quot;</code>. The container is <code>pointer-events-none fixed z-[100]</code>; individual toasts re-enable pointer events. Timers are cleared on dismiss and on component destroy.</p>
      <p class=\"mt-2\">Type icons: success uses Check (green), error uses CircleX (red), warning uses TriangleAlert (yellow), info uses Info (blue). Default shows no icon. Loading uses a spinner.</p>',
  ])
</div>