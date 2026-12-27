<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Label is a styled native <code>&lt;label&gt;</code> for form controls. Connect it to a control with <code>for</code> and an <code>id</code> so a click on the label focuses or toggles the control.
  </p>

  <x-playground.example
    title="Basic label"
    description="Use the same value in the label for attribute and the control id. The label becomes part of the click target, which is important on mobile."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-2">
        <x-ui::label for="demo-label-email">Email address</x-ui::label>
        <x-ui::input id="demo-label-email" type="email" placeholder="you@example.com" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::label for="demo-label-email">Email address</x-ui::label>
<x-ui::input id="demo-label-email" type="email" placeholder="you@example.com" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With checkbox and switch"
    description="A label next to a control increases the click area. Wrap both in a flex row with a small gap. Radio Group composition is shown on its own page."
    >
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-label-check" checked />
          <x-ui::label for="demo-label-check">Accept the terms</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-label-switch" checked />
          <x-ui::label for="demo-label-switch">Enable notifications</x-ui::label>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-2">
  <x-ui::checkbox id="demo-label-check" checked />
  <x-ui::label for="demo-label-check">Accept the terms</x-ui::label>
</div>

<div class="flex items-center gap-2">
  <x-ui::switch id="demo-label-switch" checked />
  <x-ui::label for="demo-label-switch">Enable notifications</x-ui::label>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Required marker and extra text"
    description="Add a required marker or a helper hint inside the label. Put a hint below the field with Field Description; do not overload the label text."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-2">
        <div class="flex items-center justify-between gap-2">
          <x-ui::label for="demo-label-pass">Password</x-ui::label>
          <a href="#example" class="text-xs text-muted-foreground underline-offset-4 hover:text-foreground hover:underline">Forgot password?</a>
        </div>
        <x-ui::input id="demo-label-pass" type="password" placeholder="At least 8 characters" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center justify-between gap-2">
  <x-ui::label for="demo-label-pass">Password</x-ui::label>
  <a href="#example" class="text-xs text-muted-foreground underline-offset-4 hover:text-foreground hover:underline">Forgot password?</a>
</div>
<x-ui::input id="demo-label-pass" type="password" placeholder="At least 8 characters" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled with Field"
    description="Label has peer-disabled styles, but when the control is not a direct sibling the peer selector cannot match. Use FieldLabel inside Field with data-disabled=&quot;true&quot; to dim the label with the field."
    note="<code>FieldLabel</code> is the label variant for forms. It gets the dimmed look from <code>group-data-[disabled=true]/field:opacity-50</code>.">
    <x-slot:preview>
      <x-ui::field data-disabled="true" class="max-w-sm">
        <x-ui::field-label for="demo-label-disabled">Workspace name</x-ui::field-label>
        <x-ui::input id="demo-label-disabled" value="Acme Inc." disabled />
        <x-ui::field-description>Workspace names cannot be changed.</x-ui::field-description>
      </x-ui::field>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field data-disabled="true" class="max-w-sm">
  <x-ui::field-label for="demo-label-disabled">Workspace name</x-ui::field-label>
  <x-ui::input id="demo-label-disabled" value="Acme Inc." disabled />
  <x-ui::field-description>Workspace names cannot be changed.</x-ui::field-description>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom classes"
    description="Label accepts any Tailwind classes. Use it for small captions, uppercase section labels or labels with icons."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-4">
        <div class="grid gap-2">
          <x-ui::label for="demo-label-caps" class="text-xs tracking-wide text-muted-foreground uppercase">Project name</x-ui::label>
          <x-ui::input id="demo-label-caps" placeholder="weblegko-ui" />
        </div>
        <div class="grid gap-2">
          <x-ui::label for="demo-label-icon" class="gap-1.5 text-muted-foreground"><x-ui::icon name="bell" class="size-3.5" /> Alert email</x-ui::label>
          <x-ui::input id="demo-label-icon" type="email" placeholder="alerts@example.com" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::label for="demo-label-caps" class="text-xs tracking-wide text-muted-foreground uppercase">Project name</x-ui::label>
<x-ui::input id="demo-label-caps" placeholder="weblegko-ui" />

<x-ui::label for="demo-label-icon" class="gap-1.5 text-muted-foreground"><x-ui::icon name="bell" class="size-3.5" /> Alert email</x-ui::label>
<x-ui::input id="demo-label-icon" type="email" placeholder="alerts@example.com" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::label',
    'description' => 'renders a native label element with form label styles.',
    'props' => [
      ['for', 'string', '—', 'The id of the control the label belongs to.'],
      ['class', 'string', '—', 'Merged with the base classes.'],
      ['other attributes', 'attributes', '—', 'Passed to the label element.'],
    ],
    'slots' => [
      ['default', 'Label text, an icon or a small hint.'],
    ],
    'notes' => 'Label has no JavaScript, no props and no events. It dims when the previous sibling has the <code>peer</code> class and is disabled. For forms with buttons, checkboxes or radio groups, use <code>x-ui::field-label</code> inside <code>x-ui::field</code> so the label, description and error share one layout and the disabled state.',
  ])
</div>
