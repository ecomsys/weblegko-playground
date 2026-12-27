<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Skeleton is a pulsing placeholder used while content loads. Use it to preserve layout and signal that data is on the way instead of showing an empty region or a spinner. The component is a single styled div: set width, height, shape and radius with utilities. It has no state and should be replaced by real content when loading finishes.
  </p>

  <x-playground.example
    title="Profile placeholder"
    description="Combine a circular avatar placeholder with two text lines. Give each Skeleton explicit size classes: h-4 for text lines, rounded-full for an avatar, and widths that match the expected content."
    note="Skeletons are decorative; add aria-hidden=&quot;true&quot; to them and mark the loading region with aria-busy=&quot;true&quot; so screen readers are not read a pile of empty divs.">
    <x-slot:preview>
      <div class="flex items-center gap-3" aria-busy="true" aria-label="Loading profile">
        <x-ui::skeleton class="size-10 rounded-full" aria-hidden="true" />
        <div class="space-y-2">
          <x-ui::skeleton class="h-4 w-40" aria-hidden="true" />
          <x-ui::skeleton class="h-4 w-28" aria-hidden="true" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-3" aria-busy="true" aria-label="Loading profile">
  <x-ui::skeleton class="size-10 rounded-full" aria-hidden="true" />
  <div class="space-y-2">
    <x-ui::skeleton class="h-4 w-40" aria-hidden="true" />
    <x-ui::skeleton class="h-4 w-28" aria-hidden="true" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Card placeholder"
    description="Mirror the final card layout: a media block, title, description lines and a footer row. Using the same spacing and borders as the loaded content avoids layout shift when the real data appears."
    note="Skeleton uses bg-muted and animate-pulse. Add motion-reduce:animate-none when you want to honour the reduced-motion preference; the component does not disable the animation by itself.">
    <x-slot:preview>
      <x-ui::card class="w-full max-w-sm" aria-busy="true" aria-label="Loading project card">
        <x-ui::skeleton class="h-28 w-full rounded-none" aria-hidden="true" />
        <x-ui::card-header>
          <x-ui::skeleton class="h-4 w-32" aria-hidden="true" />
          <x-ui::skeleton class="h-3 w-48" aria-hidden="true" />
        </x-ui::card-header>
        <x-ui::card-content class="space-y-2">
          <x-ui::skeleton class="h-3 w-full" aria-hidden="true" />
          <x-ui::skeleton class="h-3 w-4/5" aria-hidden="true" />
        </x-ui::card-content>
        <x-ui::card-footer class="justify-between" aria-hidden="true">
          <x-ui::skeleton class="h-3 w-20" aria-hidden="true" />
          <x-ui::skeleton class="h-8 w-20 rounded-md" aria-hidden="true" />
        </x-ui::card-footer>
      </x-ui::card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card class="w-full max-w-sm" aria-busy="true" aria-label="Loading project card">
  <x-ui::skeleton class="h-28 w-full rounded-none" aria-hidden="true" />
  <x-ui::card-header>
    <x-ui::skeleton class="h-4 w-32" aria-hidden="true" />
    <x-ui::skeleton class="h-3 w-48" aria-hidden="true" />
  </x-ui::card-header>
  <x-ui::card-content class="space-y-2">
    <x-ui::skeleton class="h-3 w-full" aria-hidden="true" />
    <x-ui::skeleton class="h-3 w-4/5" aria-hidden="true" />
  </x-ui::card-content>
  <x-ui::card-footer class="justify-between" aria-hidden="true">
    <x-ui::skeleton class="h-3 w-20" aria-hidden="true" />
    <x-ui::skeleton class="h-8 w-20 rounded-md" aria-hidden="true" />
  </x-ui::card-footer>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="List placeholder"
    description="Repeat short rows with the same gaps as the loaded list. Use smaller rounded-md blocks for buttons or thumbnails and keep all skeletons aria-hidden inside a region labelled with aria-busy."
    note="Do not animate indefinitely without real loading logic: replace skeletons when data arrives or when an error occurs. Use Empty for the final no-data state.">
    <x-slot:preview>
      <div class="w-full max-w-sm space-y-3" aria-busy="true" aria-label="Loading tasks">
        @foreach (range(1, 4) as $item)
          <div class="flex items-center gap-3 rounded-lg border border-border p-3">
            <x-ui::skeleton class="size-9 rounded-md" aria-hidden="true" />
            <div class="flex-1 space-y-2">
              <x-ui::skeleton class="h-3 w-2/3" aria-hidden="true" />
              <x-ui::skeleton class="h-3 w-1/3" aria-hidden="true" />
            </div>
            <x-ui::skeleton class="h-6 w-12 rounded-full" aria-hidden="true" />
          </div>
        @endforeach
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-sm space-y-3" aria-busy="true" aria-label="Loading tasks">
  @foreach (range(1, 4) as $item)
    <div class="flex items-center gap-3 rounded-lg border border-border p-3">
      <x-ui::skeleton class="size-9 rounded-md" aria-hidden="true" />
      <div class="flex-1 space-y-2">
        <x-ui::skeleton class="h-3 w-2/3" aria-hidden="true" />
        <x-ui::skeleton class="h-3 w-1/3" aria-hidden="true" />
      </div>
      <x-ui::skeleton class="h-6 w-12 rounded-full" aria-hidden="true" />
    </div>
  @endforeach
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::skeleton',
    'description' => 'pulsing placeholder block shown while content loads.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes; set size, width, height and radius here.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element; add aria-hidden=&quot;true&quot; on decorative placeholders.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Skeleton renders an empty <code>div</code> with <code>data-slot=&quot;skeleton&quot;</code> and <code>animate-pulse rounded-md bg-muted</code>. It accepts no children and has no props besides <code>class</code> and HTML attributes. It has no JavaScript, no Alpine state, no focus handling and emits no events.</p>
      <p class="mt-2">Sizing: there is no built-in default size other than the content-less div, so always set at least a width and height (<code>h-4 w-40</code>, <code>size-10 rounded-full</code>, <code>h-28 w-full</code>). Use <code>rounded-full</code> for avatars and pills, <code>rounded-none</code> for full-bleed media, and a parent grid/flex that matches the loaded layout.</p>
      <p class="mt-2">A11y: screen readers may ignore empty divs, but mark them explicitly with <code>aria-hidden=&quot;true&quot;</code> and put <code>aria-busy=&quot;true&quot;</code> on the container that is loading. When loading completes, remove the skeleton and the busy flag; do not leave skeletons visible without eventual content. Skeleton has no built-in <code>role=&quot;status&quot;</code> text — add a visually hidden loading message or use Spinner with its <code>label</code> when an announcement is needed.</p>
      <p class="mt-2">Limitations: only the pulsing animation and muted colour are built in; there are no shimmer gradients, no variants, no count support and no reduced-motion preference handling (add <code>motion-reduce:animate-none</code>). Because <code>animate-pulse</code> is combined with your classes through Tailwind utility order, overriding the background or radius works normally, but custom animations should be added with utilities that win the cascade or arbitrary variants. Skeleton is inline layout and is not portaled.</p>',
  ])
</div>
