<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Spinner is an animated loading indicator. Use it for short, indeterminate waits inside buttons, inputs, cards or page sections. It is an inline SVG with role=&quot;status&quot; and an accessible label prop, sized with the usual size utilities and coloured by the current text colour. For page-sized initial loads, a Skeleton that preserves layout is usually better.
  </p>

  <x-playground.example
    title="Sizes and colours"
    description="Spinner is size-4 by default. Pass a size utility such as size-6 or size-8 to scale it; the stroke uses currentColor, so text-muted-foreground or any text colour changes the spinner colour. The label prop sets the aria-label and defaults to Loading."
    note="label sets the aria-label of the svg and is announced by screen readers only; it is not shown as visible text. Add any visible text next to the spinner yourself. Passing aria-label as an attribute overrides label.">
    <x-slot:preview>
      <div class="flex items-center gap-4">
        <x-ui::spinner />
        <x-ui::spinner class="size-6" />
        <x-ui::spinner class="size-8" />
        <x-ui::spinner label="Saving" class="text-muted-foreground" />
        <x-ui::spinner label="Uploading" class="size-6 text-primary" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-4">
  <x-ui::spinner />
  <x-ui::spinner class="size-6" />
  <x-ui::spinner class="size-8" />
  <x-ui::spinner label="Saving" class="text-muted-foreground" />
  <x-ui::spinner label="Uploading" class="size-6 text-primary" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Inside a disabled button while submitting"
    description="Put Spinner before the button text and disable the button while the request is running. The spinner inherits the button's text colour, so it works on primary, outline and destructive buttons without extra classes."
    note="There is no built-in button loading prop; combine disabled, aria-busy and Spinner yourself. Disabled buttons are skipped by Tab and do not fire click handlers.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-3">
        <x-ui::button disabled aria-busy="true">
          <x-ui::spinner label="Saving" />
          Saving...
        </x-ui::button>
        <x-ui::button variant="outline" disabled aria-busy="true">
          <x-ui::spinner label="Loading" />
          Loading
        </x-ui::button>
        <x-ui::button variant="secondary" disabled aria-busy="true">
          <x-ui::spinner label="Syncing" class="size-3.5" />
          Syncing
        </x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap items-center gap-3">
  <x-ui::button disabled aria-busy="true">
    <x-ui::spinner label="Saving" />
    Saving...
  </x-ui::button>
  <x-ui::button variant="outline" disabled aria-busy="true">
    <x-ui::spinner label="Loading" />
    Loading
  </x-ui::button>
  <x-ui::button variant="secondary" disabled aria-busy="true">
    <x-ui::spinner label="Syncing" class="size-3.5" />
    Syncing
  </x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Page section loading state"
    description="Centre a larger Spinner with a visible status text in a bordered container. Keep the label prop and visible text consistent so sighted and screen-reader users get the same message."
    note="Spinner does not lock or block anything. If the section should not be interacted with while loading, add aria-busy and pointer-events-none or replace the controls with the loading state.">
    <x-slot:preview>
      <div class="flex w-full max-w-sm flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-border p-8 text-center">
        <x-ui::spinner label="Loading activity" class="size-8 text-muted-foreground" />
        <div class="space-y-1">
          <p class="text-sm font-medium">Loading activity</p>
          <p class="text-sm text-muted-foreground">Fetching recent events...</p>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex w-full max-w-sm flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-border p-8 text-center">
  <x-ui::spinner label="Loading activity" class="size-8 text-muted-foreground" />
  <div class="space-y-1">
    <p class="text-sm font-medium">Loading activity</p>
    <p class="text-sm text-muted-foreground">Fetching recent events...</p>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::spinner',
    'description' => 'inline animated loading indicator with status semantics.',
    'props' => [
      ['label', 'string', "Loading", "Accessible name for screen readers. It is written to aria-label and is not rendered as visible text."],
      ['class', 'string', '—', 'Merged with the root classes; use size-* to scale and text-* to colour.'],
      ['any attributes', 'attributes', '—', 'Passed to the svg element.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Spinner renders an inline SVG with <code>data-slot=&quot;spinner&quot;</code>, <code>role=&quot;status&quot;</code>, <code>aria-label</code> and a single arc path. Stroke is <code>currentColor</code> with stroke-width 2 and linecap round. It has no JavaScript, no state, no focusable element and no events.</p>
      <p class=\"mt-2\">Sizing and colour: default is <code>size-4 animate-spin</code>. Pass <code>size-5</code>, <code>size-6</code> or <code>size-8</code> to scale; the icon grows around its viewBox and stays crisp. Colour comes from inherited CSS colour; use <code>text-muted-foreground</code>, <code>text-primary</code> or the current button colour. Because it is inline-flex friendly, place it next to text with a flex container and gap.</p>
      <p class=\"mt-2\">A11y: <code>role=&quot;status&quot;</code> implies a polite live region, so the <code>aria-label</code> announces the loading state. There is no visually hidden text element; the SVG itself carries the label. If several spinners render at once, screen readers may announce each one — for lists, consider labelling one container and using <code>aria-hidden=&quot;true&quot;</code> on extra spinners instead of relying on duplicates.</p>
      <p class=\"mt-2\">Limitations: no sizes, variants, colours, dots or bar types are built in — only the single arc; no <code>prefers-reduced-motion</code> handling, so add <code>motion-reduce:animate-none</code> if the animation should stop for users who prefer reduced motion (the spinner then becomes a static arc). Passing <code>aria-label</code> as an attribute duplicates the attribute from the prop; use <code>label</code> instead. Spinner is inline and is not portaled; it never blocks interaction or overlay content.</p>',
  ])
</div>