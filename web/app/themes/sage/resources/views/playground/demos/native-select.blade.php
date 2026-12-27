<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Native Select is a styled native <code>&lt;select&gt;</code>. It uses the browser menu on every device, supports option groups, works without JavaScript and submits directly with a form.
  </p>

  <x-playground.example
    title="Basic native select"
    description="Put Native Select Option items inside Native Select. The native select has a chevron icon on the right and keeps the browser keyboard behavior: arrows, Home, End and type-ahead."
    note="Use <code>aria-label</code> when there is no visible label. For a visible label, wrap the select in Field or connect a Label with <code>for</code> and <code>id</code>.">
    <x-slot:preview>
      <x-ui::native-select class="w-56" aria-label="Select a fruit">
        <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
        <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
        <x-ui::native-select-option value="blueberry">Blueberry</x-ui::native-select-option>
        <x-ui::native-select-option value="grapes">Grapes</x-ui::native-select-option>
      </x-ui::native-select>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::native-select class="w-56" aria-label="Select a fruit">
  <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
  <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
  <x-ui::native-select-option value="blueberry">Blueberry</x-ui::native-select-option>
  <x-ui::native-select-option value="grapes">Grapes</x-ui::native-select-option>
</x-ui::native-select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Option groups and disabled options"
    description="Use Native Select Opt Group with a label to group options. Set disabled on a single option or on the whole optgroup to block selection."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::native-select aria-label="Select food">
          <x-ui::native-select-option value="" disabled>Select food</x-ui::native-select-option>
          <x-ui::native-select-optgroup label="Fruits">
            <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
            <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
          </x-ui::native-select-optgroup>
          <x-ui::native-select-optgroup label="Vegetables">
            <x-ui::native-select-option value="carrot">Carrot</x-ui::native-select-option>
            <x-ui::native-select-option value="potato">Potato</x-ui::native-select-option>
            <x-ui::native-select-option value="onion" disabled>Onion (disabled)</x-ui::native-select-option>
          </x-ui::native-select-optgroup>
          <x-ui::native-select-optgroup label="Unavailable" disabled>
            <x-ui::native-select-option value="truffle">Truffle</x-ui::native-select-option>
          </x-ui::native-select-optgroup>
        </x-ui::native-select>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::native-select aria-label="Select food">
  <x-ui::native-select-option value="" disabled>Select food</x-ui::native-select-option>
  <x-ui::native-select-optgroup label="Fruits">
    <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
    <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
  </x-ui::native-select-optgroup>
  <x-ui::native-select-optgroup label="Vegetables">
    <x-ui::native-select-option value="carrot">Carrot</x-ui::native-select-option>
    <x-ui::native-select-option value="potato">Potato</x-ui::native-select-option>
    <x-ui::native-select-option value="onion" disabled>Onion (disabled)</x-ui::native-select-option>
  </x-ui::native-select-optgroup>
  <x-ui::native-select-optgroup label="Unavailable" disabled>
    <x-ui::native-select-option value="truffle">Truffle</x-ui::native-select-option>
  </x-ui::native-select-optgroup>
</x-ui::native-select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sizes and widths"
    description="Native Select has two sizes: default (h-8) and sm (h-7). Change the width with a Tailwind class on the component."
    >
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::native-select class="w-44" aria-label="Default size">
          <x-ui::native-select-option>Default size</x-ui::native-select-option>
        </x-ui::native-select>
        <x-ui::native-select size="sm" class="w-40" aria-label="Small size">
          <x-ui::native-select-option>Small size</x-ui::native-select-option>
        </x-ui::native-select>
        <x-ui::native-select class="w-72" aria-label="Wide select">
          <x-ui::native-select-option>Wide select (w-72)</x-ui::native-select-option>
        </x-ui::native-select>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::native-select class="w-44" aria-label="Default size">
  <x-ui::native-select-option>Default size</x-ui::native-select-option>
</x-ui::native-select>

<x-ui::native-select size="sm" class="w-40" aria-label="Small size">
  <x-ui::native-select-option>Small size</x-ui::native-select-option>
</x-ui::native-select>

<x-ui::native-select class="w-72" aria-label="Wide select">
  <x-ui::native-select-option>Wide select (w-72)</x-ui::native-select-option>
</x-ui::native-select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled, invalid and Field"
    description="Disable the select with the native disabled attribute. Use aria-invalid=&quot;true&quot; for validation errors and Field to add a label, a description and an error message."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::field>
          <x-ui::field-label for="demo-native-role">Role</x-ui::field-label>
          <x-ui::native-select id="demo-native-role" name="role" class="w-full">
            <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
            <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
            <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
          </x-ui::native-select>
          <x-ui::field-description>Editors can change content but not billing.</x-ui::field-description>
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-native-plan">Plan</x-ui::field-label>
          <x-ui::native-select id="demo-native-plan" aria-invalid="true" class="w-full">
            <x-ui::native-select-option value="">Select a plan</x-ui::native-select-option>
            <x-ui::native-select-option value="starter">Starter</x-ui::native-select-option>
            <x-ui::native-select-option value="pro">Pro</x-ui::native-select-option>
          </x-ui::native-select>
          <x-ui::field-error :errors="['Choose a plan to continue.']" />
        </x-ui::field>

        <x-ui::field data-disabled="true">
          <x-ui::field-label for="demo-native-disabled">Region</x-ui::field-label>
          <x-ui::native-select id="demo-native-disabled" disabled class="w-full">
            <x-ui::native-select-option>Europe</x-ui::native-select-option>
          </x-ui::native-select>
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field>
  <x-ui::field-label for="demo-native-role">Role</x-ui::field-label>
  <x-ui::native-select id="demo-native-role" name="role" class="w-full">
    <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
    <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
    <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
  </x-ui::native-select>
  <x-ui::field-description>Editors can change content but not billing.</x-ui::field-description>
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-native-plan">Plan</x-ui::field-label>
  <x-ui::native-select id="demo-native-plan" aria-invalid="true" class="w-full">
    <x-ui::native-select-option value="">Select a plan</x-ui::native-select-option>
    <x-ui::native-select-option value="starter">Starter</x-ui::native-select-option>
    <x-ui::native-select-option value="pro">Pro</x-ui::native-select-option>
  </x-ui::native-select>
  <x-ui::field-error :errors="['Choose a plan to continue.']" />
</x-ui::field>

<x-ui::field data-disabled="true">
  <x-ui::field-label for="demo-native-disabled">Region</x-ui::field-label>
  <x-ui::native-select id="demo-native-disabled" disabled class="w-full">
    <x-ui::native-select-option>Europe</x-ui::native-select-option>
  </x-ui::native-select>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reactive value and form submission"
    description="Bind the select with x-model to show the current value, and submit the same select in a form. Native Select accepts x-model and all Alpine attributes on the select element."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ role: 'editor' }">
        <x-ui::label for="demo-native-reactive">Role</x-ui::label>
        <x-ui::native-select id="demo-native-reactive" name="role" x-model="role" class="w-full">
          <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
          <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
          <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
        </x-ui::native-select>
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="role">editor</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ role: 'editor' }">
  <x-ui::label for="demo-native-reactive">Role</x-ui::label>
  <x-ui::native-select id="demo-native-reactive" name="role" x-model="role" class="w-full">
    <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
    <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
    <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
  </x-ui::native-select>
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="role">editor</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Inside a form"
    description="Native Select needs no JavaScript to submit. The form handler reads FormData, so the selected value appears as a normal form field."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label for="demo-native-form">Timezone</x-ui::field-label>
          <x-ui::native-select id="demo-native-form" name="timezone" class="w-full">
            <x-ui::native-select-option value="est">Eastern Standard Time</x-ui::native-select-option>
            <x-ui::native-select-option value="cet" selected>Central European Time</x-ui::native-select-option>
            <x-ui::native-select-option value="jst">Japan Standard Time</x-ui::native-select-option>
          </x-ui::native-select>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label for="demo-native-form">Timezone</x-ui::field-label>
    <x-ui::native-select id="demo-native-form" name="timezone" class="w-full">
      <x-ui::native-select-option value="est">Eastern Standard Time</x-ui::native-select-option>
      <x-ui::native-select-option value="cet" selected>Central European Time</x-ui::native-select-option>
      <x-ui::native-select-option value="jst">Japan Standard Time</x-ui::native-select-option>
    </x-ui::native-select>
  </x-ui::field>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::native-select',
    'description' => 'renders a wrapper with a styled native select and a chevron icon.',
    'props' => [
      ['size', 'string', 'default', 'Size: default (h-8) or sm (h-7).'],
      ['class', 'string', '—', 'Applied to the wrapper; the select fills its width. Use w-* classes.'],
      ['other attributes', 'attributes', '—', 'Passed to the native select: id, name, required, disabled, multiple, aria-label, aria-invalid, x-model, x-on:*.'],
    ],
    'slots' => [
      ['default', 'Native Select Option and Native Select Opt Group elements.'],
    ],
    'events' => [
      ['change', 'native Event', 'Native select change event; use x-on:change or x-model.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::native-select-option</code> — native <code>option</code>; attributes <code>value</code>, <code>disabled</code>, <code>selected</code> pass through.</li>
        <li><code>x-ui::native-select-optgroup</code> — native <code>optgroup</code>; prop/attribute <code>label</code> and <code>disabled</code>.</li>
      </ul>
      <p class="mt-2">Native Select has no JavaScript of its own. It uses the operating system menu, which is best on mobile and inside dense forms. For a custom menu with icons and type-ahead use <code>x-ui::select</code>.</p>',
  ])
</div>
