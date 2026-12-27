<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Toast notifications in Weblegko UI are provided by Sonner, as in current shadcn/ui. There is no separate Toast component or Toast markup: render <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">&lt;x-ui::sonner /&gt;</code> once in your layout and call the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">toast()</code> helper. <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">x-ui::toaster</code> is an alias of the same component. Use toasts for transient confirmations and background results; use Alert Dialog when the user must decide something before continuing.
  </p>

  <x-playground.example
    title="Showing a toast"
    description="Add Sonner to the page and trigger toast(message, options) from Alpine. The toast is added to the stack in the configured corner, announced politely and auto-dismissed after four seconds unless a duration is given."
    note="The toaster for this page is rendered in the Toaster alias example below. In your layout add one toaster near the end of body; the stack is portaled and fixed to the viewport corner.">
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
    title="Toaster alias"
    description="x-ui::toaster is an alias of x-ui::sonner and renders the same toaster markup. Use whichever name fits your layout; both accept position and duration. This example mounts the single toaster for the whole page with the default bottom-right position."
    note="Position values are top-left, top-center, top-right, bottom-left, bottom-center and bottom-right (default). Only one toaster is active per page: the most recently initialized one receives toasts.">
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
    title="Types, actions and dismissal"
    description="Use the type helpers success, error, warning, info and loading for icon and colour. Pass action with label and onClick to offer an undo button; call toast.dismiss(id) to remove one toast or toast.dismiss() to clear the stack."
    note="These buttons target the single toaster rendered in the previous example. In a real layout render exactly one toaster near the end of body (inside your app shell is fine; it is moved to the portal root).">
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
    title="Loading toast updated by id"
    description="Loading toasts do not time out. Store the id returned by toast.loading and pass it to toast.success or toast.error to update the same toast when the work finishes."
    note="Updating with an existing id replaces message, description, type, duration and action fields and restarts the auto-dismiss timer for the updated type.">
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
    'title' => 'x-ui::sonner (alias x-ui::toaster)',
    'description' => 'toast notification stack; there is no separate Toast component.',
    'props' => [
      ['position', 'string', "bottom-right", "top-left, top-center, top-right, bottom-left, bottom-center or bottom-right."],
      ['duration', 'int', "4000", "Default auto-dismiss time in milliseconds; 0 keeps toasts open. Loading toasts never auto-dismiss."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Weblegko UI follows the current shadcn/ui model: Toast is replaced by Sonner. The component classes available are <code>Sonner</code> (<code>x-ui::sonner</code>) and <code>Toaster</code> (<code>x-ui::toaster</code>), which renders the same <code>sonner</code> view. There are no <code>Toast</code>, <code>ToastTitle</code>, <code>ToastDescription</code>, <code>ToastAction</code> or <code>ToastViewport</code> components in the library, despite the legacy Toast page name.</p>
      <p class="mt-2">Calling the helper: <code>toast(message, options)</code>, <code>toast.success()</code>, <code>toast.error()</code>, <code>toast.warning()</code>, <code>toast.info()</code>, <code>toast.loading()</code> and <code>toast.dismiss(id?)</code> are available as <code>window.toast</code> and as the Alpine magic <code>$toast</code>. Options: <code>id</code>, <code>description</code>, <code>type</code>/<code>variant</code>, <code>duration</code>, <code>action: { label, onClick }</code>. See the Sonner page for the full JavaScript API and rendered DOM slots.</p>
      <p class="mt-2">A11y and limitations: toasts use <code>role=&quot;status&quot;</code> with <code>aria-live=&quot;polite&quot;</code>, a native action button and a close button labelled <code>Close toast</code>. Focus is not moved or trapped, and the stack does not block page interaction or scrolling. One toaster is enough for most pages. Multiple toasters are supported by giving each an id and passing toaster in toast() options; toasts triggered before a toaster mounts are queued and shown after init. There is no swipe-to-dismiss, pause-on-hover, promise helper, exit animation or custom event API. Toasts are not a substitute for Alert Dialog for blocking decisions.</p>',
  ])
</div>
