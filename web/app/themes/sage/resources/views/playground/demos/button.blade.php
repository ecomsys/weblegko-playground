<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Button triggers an action or a navigation. Use it for the main action of a block, for form submission and for links that must look like actions.
    The component renders a native <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;button&gt;</code> by default, or an <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;a&gt;</code> when you set <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">href</code>.
  </p>

  <x-playground.example
    title="Variants"
    description="Six visual variants for different levels of emphasis. Use one primary action per block and outline or ghost for secondary actions.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button>Default</x-ui::button>
        <x-ui::button variant="secondary">Secondary</x-ui::button>
        <x-ui::button variant="destructive">Destructive</x-ui::button>
        <x-ui::button variant="outline">Outline</x-ui::button>
        <x-ui::button variant="ghost">Ghost</x-ui::button>
        <x-ui::button variant="link">Link</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button>Default</x-ui::button>
<x-ui::button variant="secondary">Secondary</x-ui::button>
<x-ui::button variant="destructive">Destructive</x-ui::button>
<x-ui::button variant="outline">Outline</x-ui::button>
<x-ui::button variant="ghost">Ghost</x-ui::button>
<x-ui::button variant="link">Link</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sizes"
    description="Eight sizes from extra small to large icon-only buttons. Icon sizes keep a square shape and need an aria-label."
    note="<code>xs</code>, <code>icon-xs</code> and <code>icon-sm</code> align with compact toolbars and cards. Use <code>icon</code> for standard toolbars and <code>icon-lg</code> for touch targets.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button size="xs">Extra small</x-ui::button>
        <x-ui::button size="sm">Small</x-ui::button>
        <x-ui::button>Default</x-ui::button>
        <x-ui::button size="lg">Large</x-ui::button>
        <x-ui::button size="icon" aria-label="Add"><x-ui::icon name="plus" /></x-ui::button>
        <x-ui::button size="icon-xs" aria-label="Add small"><x-ui::icon name="plus" /></x-ui::button>
        <x-ui::button size="icon-sm" aria-label="Add medium"><x-ui::icon name="plus" /></x-ui::button>
        <x-ui::button size="icon-lg" aria-label="Add large"><x-ui::icon name="plus" /></x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button size="xs">Extra small</x-ui::button>
<x-ui::button size="sm">Small</x-ui::button>
<x-ui::button>Default</x-ui::button>
<x-ui::button size="lg">Large</x-ui::button>
<x-ui::button size="icon" aria-label="Add"><x-ui::icon name="plus" /></x-ui::button>
<x-ui::button size="icon-xs" aria-label="Add small"><x-ui::icon name="plus" /></x-ui::button>
<x-ui::button size="icon-sm" aria-label="Add medium"><x-ui::icon name="plus" /></x-ui::button>
<x-ui::button size="icon-lg" aria-label="Add large"><x-ui::icon name="plus" /></x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With icons"
    description="Icons can go before or after the label, or replace the label for icon-only buttons. Use data-icon to let the button adjust its padding."
    note="Always add <code>aria-label</code> to icon-only buttons. Do not add <code>size-*</code> classes to icons inside the default size: the button sizes them to <code>1rem</code> automatically.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button><x-ui::icon name="plus" data-icon="inline-start" /> New project</x-ui::button>
        <x-ui::button variant="outline"><x-ui::icon name="mail" data-icon="inline-start" /> Send email</x-ui::button>
        <x-ui::button variant="outline">Continue <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
        <x-ui::button size="sm" variant="ghost"><x-ui::icon name="trash" data-icon="inline-start" /> Delete</x-ui::button>
        <x-ui::button size="icon" variant="outline" aria-label="Search"><x-ui::icon name="search" /></x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button><x-ui::icon name="plus" data-icon="inline-start" /> New project</x-ui::button>
<x-ui::button variant="outline"><x-ui::icon name="mail" data-icon="inline-start" /> Send email</x-ui::button>
<x-ui::button variant="outline">Continue <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
<x-ui::button size="sm" variant="ghost"><x-ui::icon name="trash" data-icon="inline-start" /> Delete</x-ui::button>
<x-ui::button size="icon" variant="outline" aria-label="Search"><x-ui::icon name="search" /></x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="States"
    description="Disabled, loading and invalid states. A loading button shows a Spinner, keeps its width and blocks repeated clicks."
    note="The component has no built-in <code>loading</code> prop. Compose it from a disabled button and <code>&lt;x-ui::spinner /&gt;</code>. For server validation errors, set <code>aria-invalid=&quot;true&quot;</code> — the button gets the destructive ring.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button disabled>Disabled</x-ui::button>
        <x-ui::button variant="outline" disabled>Disabled outline</x-ui::button>
        <x-ui::button disabled aria-busy="true"><x-ui::spinner class="size-4" /> Saving...</x-ui::button>
        <x-ui::button variant="destructive" aria-invalid="true">Invalid</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button disabled>Disabled</x-ui::button>
<x-ui::button variant="outline" disabled>Disabled outline</x-ui::button>
<x-ui::button disabled aria-busy="true"><x-ui::spinner class="size-4" /> Saving...</x-ui::button>
<x-ui::button variant="destructive" aria-invalid="true">Invalid</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Interactive loading example"
    description="Click the button to start a fake saving request. It switches to the loading state for one second, then returns to normal."
    note="Blade renders only the initial state. The behavior comes from Alpine <code>x-data</code> and <code>x-bind</code> attributes that you pass to the component; they land on the root element.">
    <x-slot:preview>
      <div x-data="{ loading: false }">
        <x-ui::button x-on:click="if (!loading) { loading = true; setTimeout(() => loading = false, 1000) }" x-bind:disabled="loading" x-bind:aria-busy="loading ? 'true' : 'false'">
          <x-ui::spinner class="size-4" x-show="loading" />
          <span x-text="loading ? 'Saving...' : 'Save changes'">Save changes</span>
        </x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ loading: false }">
  <x-ui::button x-on:click="if (!loading) { loading = true; setTimeout(() => loading = false, 1000) }" x-bind:disabled="loading" x-bind:aria-busy="loading ? 'true' : 'false'">
    <x-ui::spinner class="size-4" x-show="loading" />
    <span x-text="loading ? 'Saving...' : 'Save changes'">Save changes</span>
  </x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Link button"
    description="Set href or as=&quot;a&quot; to render an anchor with button styles. Use it for navigation, not for actions."
    note="Weblegko UI has no <code>asChild</code>. The same result is achieved with <code>href</code> or <code>as=&quot;a&quot;</code>. For a disabled link use <code>aria-disabled=&quot;true&quot;</code> and <code>tabindex=&quot;-1&quot;</code>.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button href="#example" variant="outline">Read the guide</x-ui::button>
        <x-ui::button href="https://example.com" target="_blank" rel="noopener noreferrer">External link <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
        <x-ui::button as="a" href="#example" variant="link">Link style</x-ui::button>
        <x-ui::button href="#example" aria-disabled="true" tabindex="-1">Disabled link</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button href="#example" variant="outline">Read the guide</x-ui::button>
<x-ui::button href="https://example.com" target="_blank" rel="noopener noreferrer">External link <x-ui::icon name="arrow-right" data-icon="inline-end" /></x-ui::button>
<x-ui::button as="a" href="#example" variant="link">Link style</x-ui::button>
<x-ui::button href="#example" aria-disabled="true" tabindex="-1">Disabled link</x-ui::button>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="In forms and custom classes"
    description="Buttons accept native form attributes and any Tailwind classes. A custom class is merged with the base styles."
    note="<code>type=&quot;submit&quot;</code> submits the nearest form. The default type is <code>button</code>, so a button inside a form does not submit it by accident.">
    <x-slot:preview>
      <form class="grid max-w-md gap-4" x-data="{ submitted: false }" x-on:submit.prevent="submitted = true">
        <div class="grid gap-2">
          <x-ui::label for="demo-button-email">Email</x-ui::label>
          <x-ui::input id="demo-button-email" type="email" name="email" placeholder="you@example.com" required />
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::button type="submit">Subscribe</x-ui::button>
          <x-ui::button type="reset" variant="outline">Reset</x-ui::button>
          <x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">Custom class</x-ui::button>
        </div>
        <p class="text-sm text-emerald-600 dark:text-emerald-400" x-show="submitted" x-cloak>Form submitted.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-md gap-4" x-data="{ submitted: false }" x-on:submit.prevent="submitted = true">
  <div class="grid gap-2">
    <x-ui::label for="demo-button-email">Email</x-ui::label>
    <x-ui::input id="demo-button-email" type="email" name="email" placeholder="you@example.com" required />
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <x-ui::button type="submit">Subscribe</x-ui::button>
    <x-ui::button type="reset" variant="outline">Reset</x-ui::button>
    <x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">Custom class</x-ui::button>
  </div>
  <p class="text-sm text-emerald-600 dark:text-emerald-400" x-show="submitted" x-cloak>Form submitted.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Button group composition"
    description="Group related buttons into a single control row. Button Group removes double borders and inner rounding for you.">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Back</x-ui::button>
          <x-ui::button variant="outline">Next</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline"><x-ui::icon name="bold" /></x-ui::button>
          <x-ui::button variant="outline"><x-ui::icon name="italic" /></x-ui::button>
          <x-ui::button variant="outline"><x-ui::icon name="underline" /></x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button>Save</x-ui::button>
          <x-ui::button variant="outline"><x-ui::icon name="chevron-down" /></x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Back</x-ui::button>
  <x-ui::button variant="outline">Next</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline"><x-ui::icon name="bold" /></x-ui::button>
  <x-ui::button variant="outline"><x-ui::icon name="italic" /></x-ui::button>
  <x-ui::button variant="outline"><x-ui::icon name="underline" /></x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button>Save</x-ui::button>
  <x-ui::button variant="outline"><x-ui::icon name="chevron-down" /></x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::button',
    'description' => 'renders a button or an anchor with button styles.',
    'props' => [
      ['variant', 'string', 'default', 'Visual style: default, outline, secondary, ghost, destructive, link.'],
      ['size', 'string', 'default', 'Size: default, xs, sm, lg, icon, icon-xs, icon-sm, icon-lg.'],
      ['type', 'string', 'button', 'Native button type: button, submit or reset. Used only when the root is a button.'],
      ['href', 'string|null', 'null', 'Sets the link target and renders an anchor element.'],
      ['as', 'string|null', 'null', 'Force the root element: a renders an anchor, any other value renders a button.'],
    ],
    'slots' => [
      ['default', 'Button label and content. Icons, Spinner and text are allowed.'],
    ],
    'notes' => 'All other attributes (class, disabled, aria-*, data-*, Alpine x-* and form attributes) are passed to the root element. Use <code>data-icon="inline-start"</code> or <code>data-icon="inline-end"</code> on an icon to get compact padding. There is no <code>asChild</code>: use <code>href</code> or <code>as="a"</code> for links.',
  ])
</div>
