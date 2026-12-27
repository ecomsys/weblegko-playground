<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Badge is a compact label for status, counts, categories and tags. It renders a <code>span</code> by default, or an <code>a</code> when you pass <code>href</code>, so a badge can also be a small link.
  </p>

  <x-playground.example
    title="Variants"
    description="Six variants: default, secondary, destructive, outline, ghost and link. Use destructive for errors and warnings, secondary for neutral labels, and outline for filters.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge>Default</x-ui::badge>
        <x-ui::badge variant="secondary">Secondary</x-ui::badge>
        <x-ui::badge variant="destructive">Destructive</x-ui::badge>
        <x-ui::badge variant="outline">Outline</x-ui::badge>
        <x-ui::badge variant="ghost">Ghost</x-ui::badge>
        <x-ui::badge variant="link" href="#example">Link</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge>Default</x-ui::badge>
<x-ui::badge variant="secondary">Secondary</x-ui::badge>
<x-ui::badge variant="destructive">Destructive</x-ui::badge>
<x-ui::badge variant="outline">Outline</x-ui::badge>
<x-ui::badge variant="ghost">Ghost</x-ui::badge>
<x-ui::badge variant="link" href="#example">Link</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With icons and status dots"
    description="Add an icon before or after the text, or a small colored dot for a live status. Use data-icon to get compact padding on that side."
    note="Badge sets every direct SVG child to <code>0.75rem</code>. Add a class such as <code>size-2</code> to a dot span to keep it small.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge><x-ui::icon name="check" data-icon="inline-start" /> Verified</x-ui::badge>
        <x-ui::badge variant="secondary"><x-ui::icon name="calendar" data-icon="inline-start" /> Scheduled</x-ui::badge>
        <x-ui::badge variant="outline"><x-ui::icon name="bell" data-icon="inline-end" /> Alerts</x-ui::badge>
        <x-ui::badge variant="secondary" class="gap-1.5"><span class="size-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span> Online</x-ui::badge>
        <x-ui::badge variant="destructive" class="gap-1.5"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span> Offline</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge><x-ui::icon name="check" data-icon="inline-start" /> Verified</x-ui::badge>
<x-ui::badge variant="secondary"><x-ui::icon name="calendar" data-icon="inline-start" /> Scheduled</x-ui::badge>
<x-ui::badge variant="outline"><x-ui::icon name="bell" data-icon="inline-end" /> Alerts</x-ui::badge>
<x-ui::badge variant="secondary" class="gap-1.5"><span class="size-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span> Online</x-ui::badge>
<x-ui::badge variant="destructive" class="gap-1.5"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span> Offline</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Badges as links"
    description="Pass href (or as=&quot;a&quot;) to render an anchor with badge styles. Hover styles then underline the link or change its background."
    note="Weblegko UI has no <code>asChild</code>. Use <code>href</code> or <code>as=&quot;a&quot;</code> for a link badge. Add <code>target=&quot;_blank&quot;</code> and <code>rel=&quot;noopener noreferrer&quot;</code> for external links.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge href="#example" variant="outline">Frontend</x-ui::badge>
        <x-ui::badge href="#example" variant="secondary">Blade</x-ui::badge>
        <x-ui::badge href="https://example.com" target="_blank" rel="noopener noreferrer">External <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::badge>
        <x-ui::badge as="a" href="#example" variant="link">Link badge</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge href="#example" variant="outline">Frontend</x-ui::badge>
<x-ui::badge href="#example" variant="secondary">Blade</x-ui::badge>
<x-ui::badge href="https://example.com" target="_blank" rel="noopener noreferrer">External <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::badge>
<x-ui::badge as="a" href="#example" variant="link">Link badge</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="In cards and headings"
    description="Badges work well next to a heading, in a list of items or as counters on buttons. They do not stretch: the badge keeps its content width."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::card>
          <x-ui::card-header>
            <div class="flex items-center gap-2">
              <x-ui::card-title>Release 2.4</x-ui::card-title>
              <x-ui::badge variant="secondary">Beta</x-ui::badge>
            </div>
            <x-ui::card-description>New components and accessibility fixes.</x-ui::card-description>
          </x-ui::card-header>
          <x-ui::card-content>
            <ul class="space-y-2 text-sm">
              <li class="flex items-center justify-between gap-3">
                <span>Sidebar improvements</span>
                <x-ui::badge variant="outline">Done</x-ui::badge>
              </li>
              <li class="flex items-center justify-between gap-3">
                <span>Chart tooltips</span>
                <x-ui::badge variant="destructive">Blocked</x-ui::badge>
              </li>
            </ul>
          </x-ui::card-content>
          <x-ui::card-footer class="flex items-center gap-2">
            <x-ui::button variant="outline">Changelog</x-ui::button>
            <x-ui::button variant="ghost">Comments <x-ui::badge variant="secondary">12</x-ui::badge></x-ui::button>
          </x-ui::card-footer>
        </x-ui::card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card>
  <x-ui::card-header>
    <div class="flex items-center gap-2">
      <x-ui::card-title>Release 2.4</x-ui::card-title>
      <x-ui::badge variant="secondary">Beta</x-ui::badge>
    </div>
    <x-ui::card-description>New components and accessibility fixes.</x-ui::card-description>
  </x-ui::card-header>
  <x-ui::card-content>
    <ul class="space-y-2 text-sm">
      <li class="flex items-center justify-between gap-3">
        <span>Sidebar improvements</span>
        <x-ui::badge variant="outline">Done</x-ui::badge>
      </li>
      <li class="flex items-center justify-between gap-3">
        <span>Chart tooltips</span>
        <x-ui::badge variant="destructive">Blocked</x-ui::badge>
      </li>
    </ul>
  </x-ui::card-content>
  <x-ui::card-footer class="flex items-center gap-2">
    <x-ui::button variant="outline">Changelog</x-ui::button>
    <x-ui::button variant="ghost">Comments <x-ui::badge variant="secondary">12</x-ui::badge></x-ui::button>
  </x-ui::card-footer>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom size and style"
    description="The default badge is small and compact. Override height, padding and text size with Tailwind classes when a badge is the main status of a block."
    >
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::badge class="h-6 px-2.5 text-sm">Larger badge</x-ui::badge>
        <x-ui::badge variant="outline" class="rounded-md">Square corners</x-ui::badge>
        <x-ui::badge class="bg-emerald-600 text-white">Custom color</x-ui::badge>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::badge class="h-6 px-2.5 text-sm">Larger badge</x-ui::badge>
<x-ui::badge variant="outline" class="rounded-md">Square corners</x-ui::badge>
<x-ui::badge class="bg-emerald-600 text-white">Custom color</x-ui::badge>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::badge',
    'description' => 'renders a span, or an anchor when href is set.',
    'props' => [
      ['variant', 'string', 'default', 'Visual variant: default, secondary, destructive, outline, ghost, link.'],
      ['href', 'string|null', 'null', 'Link target. Renders an anchor element.'],
      ['as', 'string|null', 'null', 'Force the root element: a renders an anchor.'],
    ],
    'slots' => [
      ['default', 'Badge text, icon or a status dot.'],
    ],
    'notes' => 'Other attributes (<code>class</code>, <code>target</code>, <code>rel</code>, <code>aria-*</code>, <code>data-*</code>) are passed to the root element. Badge has no JavaScript and no events. There is no <code>asChild</code>: use <code>href</code> or <code>as=&quot;a&quot;</code> for links.',
  ])
</div>
