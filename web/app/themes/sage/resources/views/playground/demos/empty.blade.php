<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Empty presents an empty state: an icon or illustration, a title, a short explanation and optional actions. Use it when a list, table, search or dashboard has no data yet, no matches, or an error left nothing to show, so users understand why the area is empty and what to do next. Compose it from Empty Header, Empty Media, Empty Title, Empty Description and Empty Content.
  </p>

  <x-playground.example
    title="Empty state with icon"
    description="Put an icon in Empty Media with variant=&quot;icon&quot; for a muted rounded icon tile. Empty Header centres the title and description; Empty Content holds the primary action button."
    note="The root is centred with a dashed border and p-6; a border class adds the visible dashed outline. Use x-ui::button for actions so they keep button accessibility and variants.">
    <x-slot:preview>
      <x-ui::empty class="border">
        <x-ui::empty-header>
          <x-ui::empty-media variant="icon">
            <x-ui::icon name="box" />
          </x-ui::empty-media>
          <x-ui::empty-title>No projects yet</x-ui::empty-title>
          <x-ui::empty-description>You have not created any projects yet. Start by creating your first project.</x-ui::empty-description>
        </x-ui::empty-header>
        <x-ui::empty-content>
          <x-ui::button size="sm">Create project</x-ui::button>
        </x-ui::empty-content>
      </x-ui::empty>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::empty class="border">
  <x-ui::empty-header>
    <x-ui::empty-media variant="icon">
      <x-ui::icon name="box" />
    </x-ui::empty-media>
    <x-ui::empty-title>No projects yet</x-ui::empty-title>
    <x-ui::empty-description>You have not created any projects yet. Start by creating your first project.</x-ui::empty-description>
  </x-ui::empty-header>
  <x-ui::empty-content>
    <x-ui::button size="sm">Create project</x-ui::button>
  </x-ui::empty-content>
</x-ui::empty>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Search results with secondary actions"
    description="Without variant, Empty Media is transparent, so you can place a custom icon or image with your own size and colour. Empty Content accepts a row of actions; the ghost variant suits secondary choices like learning more."
    note="The root has no border by default; this example uses a muted rounded background. Combine it with Card or Table when the empty state lives inside a data region.">
    <x-slot:preview>
      <x-ui::empty class="rounded-xl bg-muted/40">
        <x-ui::empty-header>
          <x-ui::empty-media>
            <x-ui::icon name="search" class="size-6 text-muted-foreground" />
          </x-ui::empty-media>
          <x-ui::empty-title>No results found</x-ui::empty-title>
          <x-ui::empty-description>Try a different search term or clear the filters.</x-ui::empty-description>
        </x-ui::empty-header>
        <x-ui::empty-content>
          <div class="flex gap-2">
            <x-ui::button variant="outline" size="sm">Clear filters</x-ui::button>
            <x-ui::button variant="ghost" size="sm">Learn more</x-ui::button>
          </div>
        </x-ui::empty-content>
      </x-ui::empty>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::empty class="rounded-xl bg-muted/40">
  <x-ui::empty-header>
    <x-ui::empty-media>
      <x-ui::icon name="search" class="size-6 text-muted-foreground" />
    </x-ui::empty-media>
    <x-ui::empty-title>No results found</x-ui::empty-title>
    <x-ui::empty-description>Try a different search term or clear the filters.</x-ui::empty-description>
  </x-ui::empty-header>
  <x-ui::empty-content>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm">Clear filters</x-ui::button>
      <x-ui::button variant="ghost" size="sm">Learn more</x-ui::button>
    </div>
  </x-ui::empty-content>
</x-ui::empty>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Compact empty state inside a card"
    description="Empty can sit inside another surface such as a card. Skip Empty Content when no action is needed, and keep the description short. The layout adapts to the available width because Empty is a flex column with min-w-0 and text-balance."
    note="Empty is styled with flex-1, so it expands to fill a flex parent. Inside a non-flex block (like the card content below) it takes its content height.">
    <x-slot:preview>
      <x-ui::card class="w-full max-w-sm">
        <x-ui::card-header class="border-b">
          <x-ui::card-title>Team members</x-ui::card-title>
          <x-ui::card-description>People with access to this workspace.</x-ui::card-description>
        </x-ui::card-header>
        <x-ui::empty class="p-6">
          <x-ui::empty-header>
            <x-ui::empty-media variant="icon">
              <x-ui::icon name="user" />
            </x-ui::empty-media>
            <x-ui::empty-title>No members invited</x-ui::empty-title>
            <x-ui::empty-description>Invite a teammate to collaborate on this project.</x-ui::empty-description>
          </x-ui::empty-header>
          <x-ui::empty-content>
            <x-ui::button size="sm">Invite member</x-ui::button>
          </x-ui::empty-content>
        </x-ui::empty>
      </x-ui::card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card class="w-full max-w-sm">
  <x-ui::card-header class="border-b">
    <x-ui::card-title>Team members</x-ui::card-title>
    <x-ui::card-description>People with access to this workspace.</x-ui::card-description>
  </x-ui::card-header>
  <x-ui::empty class="p-6">
    <x-ui::empty-header>
      <x-ui::empty-media variant="icon">
        <x-ui::icon name="user" />
      </x-ui::empty-media>
      <x-ui::empty-title>No members invited</x-ui::empty-title>
      <x-ui::empty-description>Invite a teammate to collaborate on this project.</x-ui::empty-description>
    </x-ui::empty-header>
    <x-ui::empty-content>
      <x-ui::button size="sm">Invite member</x-ui::button>
    </x-ui::empty-content>
  </x-ui::empty>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::empty',
    'description' => 'empty-state block with header, media, title, description and actions.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes. Add border for a dashed outline or bg-* for a surface.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Empty Header and/or Empty Content (and custom content).'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::empty</code> — root container: centered flex column, <code>gap-4</code>, <code>rounded-xl border-dashed p-6 text-center text-balance</code>, <code>min-w-0 flex-1</code>; <code>data-slot=&quot;empty&quot;</code>. No border by default.</li>
        <li><code>x-ui::empty-header</code> — centered column with <code>max-w-sm gap-2</code>; holds media, title and description.</li>
        <li><code>x-ui::empty-media</code> — media wrapper; prop <code>variant</code>: <code>default</code> (transparent) or <code>icon</code> (rounded muted tile, <code>size-8</code>, icons default to <code>size-4</code>). Root has <code>data-slot=&quot;empty-icon&quot;</code> and <code>data-variant</code>.</li>
        <li><code>x-ui::empty-title</code> — title with <code>font-heading text-sm font-medium</code>; <code>data-slot=&quot;empty-title&quot;</code>.</li>
        <li><code>x-ui::empty-description</code> — muted description; links inside automatically get underline and primary hover colour; <code>data-slot=&quot;empty-description&quot;</code>.</li>
        <li><code>x-ui::empty-content</code> — action area: full-width column, centered, <code>max-w-sm gap-2.5</code>; place one button or a flex row of buttons; <code>data-slot=&quot;empty-content&quot;</code>.</li>
      </ul>
      <p class="mt-2">A11y and behavior: Empty is a plain layout container with no roles, state, focus handling or JavaScript. Do not put the title in a heading element unless you wrap it; the title is a styled <code>div</code>, so add your own heading structure around the region when it is a main page section (for example a <code>section</code> with an <code>aria-labelledby</code> pointing to a heading you supply). Actions should be real buttons or links; disabled buttons should also explain why nearby. There are no variants of the empty state besides Empty Media variant and no built-in loading skeleton — use Skeleton inside Empty Content for loading.</p>
      <p class="mt-2">Limitations: no illustration component, no animation and no size prop; compact layouts come from overriding padding or not using a media block. Because Empty is <code>flex-1</code>, placing it inside a flex row may stretch it; use a block wrapper or <code>self-start</code> if needed. Empty content is centred by default; left-aligned states need custom classes. Class overrides like <code>p-6</code> in the examples are merged with base utilities; if a base utility and your utility target the same property, the result depends on Tailwind utility order, so test visual changes in both themes.</p>',
  ])
</div>
