<?php

return [
    'title' => 'First Component',
    'description' => 'Use a Blade component, pass attributes, compose nested components and bind PHP values.',
    'codeTitles' => [
        'first-component.1' => 'Blade',
        'first-component.2' => 'Blade',
        'first-component.3' => 'Blade — default slot',
        'first-component.4' => 'app/UI/Components/Panel/panel.blade.php',
        'first-component.5' => 'Blade — named and default slots',
        'first-component.6' => 'Blade',
        'first-component.7' => 'Blade',
        'first-component.8' => 'Blade — Alpine state',
        'first-component.9' => 'Blade',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Your first interface</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      After Core and assets are connected, install the component you need from the Registry, for example
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add button</code>,
      and use it in a Blade template with the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code> prefix.
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>
      maps to the local <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\\UI\\Components\\Button\\Button</code>
      class and the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/Button/button.blade.php</code> template.
    </p>
    <div class="rounded-xl border border-border bg-background p-4">
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button>Save changes</x-ui::button>
        <x-ui::button variant="outline" size="sm">Cancel</x-ui::button>
        <x-ui::button variant="ghost">Reset</x-ui::button>
      </div>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'first-component.1\']" :code="$snippets[\'first-component.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Subcomponents use kebab-case names too. For example,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::dialog-trigger&gt;</code>
      maps to <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\\UI\\Components\\Dialog\\DialogTrigger</code>
      (install Dialog with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add dialog</code>).
      Two components use aliases because their names are reserved words in PHP:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::switch&gt;</code>
      uses the class <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">SwitchControl</code> and
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::empty&gt;</code>
      uses <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">EmptyState</code>.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Passing attributes</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Component props listed in the API Reference are passed as attributes. All other HTML attributes,
      including <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">id</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">name</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">disabled</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">aria-*</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-*</code>,
      Alpine <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-*</code>
      directives and form attributes, are passed to the root element.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.2\']" :code="$snippets[\'first-component.2\']" />
    <x-playground.note>
      Weblegko UI has no <code>asChild</code> prop. Button and Badge accept
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">href</code> or
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">as="a"</code>
      to render an anchor instead of a button. For other components, place a styled link in the trigger slot
      or compose the markup with the component classes. Check each component API Reference for its declared props.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Slots</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      All library components accept the default anonymous slot through
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#123;&#123; $slot &#125;&#125;</code>
      inside their Blade template. You pass content directly between the opening and closing tag.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.3\']" :code="$snippets[\'first-component.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI components do not declare named slots. Structure inside a component comes from explicit
      subcomponents such as <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::dialog-header</code>
      or <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::card-content</code>.
      Named slots are still available in Blade when you create your own wrapper component:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.4\']" :code="$snippets[\'first-component.4\']" />
    <x-playground.doc-code :title="$codeTitles[\'first-component.5\']" :code="$snippets[\'first-component.5\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Nested components</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Interactive components are composed from their subcomponents. The parent keeps shared state and the
      children pass events to it. This example builds a complete dialog with a header, footer, close action
      and primary action:
    </p>
    <div class="flex flex-wrap gap-2">
      <x-ui::dialog>
        <x-ui::dialog-trigger>Open dialog</x-ui::dialog-trigger>
        <x-ui::dialog-content>
          <x-ui::dialog-header>
            <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
            <x-ui::dialog-description>Make changes and save when you are done.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Cancel</x-ui::dialog-close>
            <x-ui::button>Save changes</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'first-component.6\']" :code="$snippets[\'first-component.6\']" />
    <x-playground.note>
      Dialog Trigger and Dialog Close already render a native button with trigger styles. Put the text directly
      inside them. Do not nest another Button inside a trigger or close component: nested buttons are invalid HTML
      and the browser separates the outer button from its content.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Dynamic PHP values</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Prefix an attribute with a colon to pass a PHP expression instead of a string. Blade renders the
      component on the server, so values from your controller, template composer or
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;php</code> block work in props and slots.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.7\']" :code="$snippets[\'first-component.7\']" />
    <x-playground.note>
      Blade renders once on the server. A PHP variable changed later in the same request does not update the
      DOM by itself. For client-side state, pass Alpine directives to the root element. The component sends
      its attributes to the root, so <code>x-data</code>, <code>x-on</code> and <code>x-bind</code> work:
    </x-playground.note>
    <x-playground.doc-code :title="$codeTitles[\'first-component.8\']" :code="$snippets[\'first-component.8\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Custom CSS classes</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Pass Tailwind classes in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code>.
      The server merges them with the component defaults using the PHP port of tailwind-merge. A class of the
      same group that comes later replaces the earlier class. Non-Tailwind classes and unrelated classes stay.
    </p>
    <div class="rounded-xl border border-border bg-background p-4">
      <x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">
        Custom class
      </x-ui::button>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'first-component.9\']" :code="$snippets[\'first-component.9\']" />
    <x-playground.note>
      Use the same modifier when overriding a state class. For example, a component class
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-0</code>
      is overridden with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-4</code>,
      not with a plain <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">right-4</code>.
      See Styling and Configuration for global variants and custom class groups.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Next steps</h2>
    <div class="grid gap-3 sm:grid-cols-3">
      <a href="{{ \\App\\Support\\PlaygroundUrls::components() }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Browse components</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Find a component and read its API Reference.</p>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'styling\') }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Styling</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Understand tokens, Tailwind Merge and rem units.</p>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'configuration\') }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Configuration</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Add variants and customize the package config.</p>
      </a>
    </div>
  </section>',
];
