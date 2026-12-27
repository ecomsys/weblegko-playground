<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Input is a native single-line field with Tailwind styles for focus, disabled and invalid states. It accepts every native attribute, native events and Alpine <code>x-model</code>.
  </p>

  <x-playground.example
    title="Basic input and types"
    description="Set type to get the native browser behavior: email validation, hidden password text, number controls and so on. Use value for the initial value and placeholder for a hint.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input type="email" placeholder="you@example.com" aria-label="Email" />
        <x-ui::input type="password" placeholder="Password" aria-label="Password" />
        <x-ui::input type="search" placeholder="Search..." aria-label="Search" />
        <x-ui::input type="number" value="12" min="0" max="100" aria-label="Quantity" />
        <x-ui::input value="Prefilled value" aria-label="Prefilled" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input type="email" placeholder="you@example.com" aria-label="Email" />
<x-ui::input type="password" placeholder="Password" aria-label="Password" />
<x-ui::input type="search" placeholder="Search..." aria-label="Search" />
<x-ui::input type="number" value="12" min="0" max="100" aria-label="Quantity" />
<x-ui::input value="Prefilled value" aria-label="Prefilled" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="File input"
    description="Use type=&quot;file&quot; to pick files. The input styles the native file button with the file: variant and keeps the chosen file name next to it."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::input type="file" aria-label="Upload avatar" />
        <x-ui::input type="file" multiple accept="image/png,image/jpeg" aria-label="Upload images" />
        <x-ui::input type="file" disabled aria-label="Disabled upload" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input type="file" aria-label="Upload avatar" />
<x-ui::input type="file" multiple accept="image/png,image/jpeg" aria-label="Upload images" />
<x-ui::input type="file" disabled aria-label="Disabled upload" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="States: disabled, readonly, invalid"
    description="Disabled blocks interaction and dims the field. readOnly keeps the value visible and focusable but not editable. aria-invalid=&quot;true&quot; adds the destructive border and ring for validation errors."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input placeholder="Disabled input" disabled aria-label="Disabled input" />
        <x-ui::input value="Read-only value" readonly aria-label="Read-only input" />
        <x-ui::input placeholder="Invalid input" aria-invalid="true" aria-label="Invalid input" />
        <x-ui::input value="Invalid with value" aria-invalid="true" readOnly aria-label="Invalid prefilled input" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input placeholder="Disabled input" disabled aria-label="Disabled input" />
<x-ui::input value="Read-only value" readonly aria-label="Read-only input" />
<x-ui::input placeholder="Invalid input" aria-invalid="true" aria-label="Invalid input" />
<x-ui::input value="Invalid with value" aria-invalid="true" readOnly aria-label="Invalid prefilled input" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With Field, Label and error"
    description="Wrap the input with Field to add a label, a description and a validation message. The description and the error sit under the field with even spacing."
    note="Pass <code>aria-invalid=&quot;true&quot;</code> to the input and <code>invalid</code> to Field, or use <code>FieldError</code> with an array of messages. More examples are on the Field page.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::field>
          <x-ui::field-label for="demo-input-email">Email</x-ui::field-label>
          <x-ui::input id="demo-input-email" type="email" placeholder="you@example.com" />
          <x-ui::field-description>We use this address only for receipts.</x-ui::field-description>
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-input-user">Username</x-ui::field-label>
          <x-ui::input id="demo-input-user" aria-invalid="true" placeholder="shadcn" value="shadcn" />
          <x-ui::field-error :errors="['Username is already taken.']" />
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field>
  <x-ui::field-label for="demo-input-email">Email</x-ui::field-label>
  <x-ui::input id="demo-input-email" type="email" placeholder="you@example.com" />
  <x-ui::field-description>We use this address only for receipts.</x-ui::field-description>
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-input-user">Username</x-ui::field-label>
  <x-ui::input id="demo-input-user" aria-invalid="true" placeholder="shadcn" value="shadcn" />
  <x-ui::field-error :errors="['Username is already taken.']" />
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Live value and character counter"
    description="Bind the input with x-model to show the current value and the length of the text. maxlength limits typing in the browser, and the counter shows how many characters are left."
    note="<code>x-model</code> works because all extra attributes are passed to the native input. No extra JavaScript is needed.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-2" x-data="{ username: '' }">
        <x-ui::label for="demo-input-username">Username</x-ui::label>
        <x-ui::input id="demo-input-username" x-model="username" maxlength="20" placeholder="shadcn" />
        <p class="text-sm text-muted-foreground">
          Value: <span class="font-medium text-foreground" x-text="username || '—'">—</span>
          · <span x-text="username.length">0</span>/20 characters
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-2" x-data="{ username: '' }">
  <x-ui::label for="demo-input-username">Username</x-ui::label>
  <x-ui::input id="demo-input-username" x-model="username" maxlength="20" placeholder="shadcn" />
  <p class="text-sm text-muted-foreground">
    Value: <span class="font-medium text-foreground" x-text="username || '—'">—</span>
    · <span x-text="username.length">0</span>/20 characters
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Size, shape and custom classes"
    description="Input has one default height (h-8). Change height, width or shape with Tailwind classes. The class is merged with the base styles."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::input class="h-10" placeholder="Tall input (h-10)" aria-label="Tall input" />
        <x-ui::input class="h-7 text-sm" placeholder="Small input (h-7)" aria-label="Small input" />
        <x-ui::input class="rounded-full px-4" placeholder="Pill input" aria-label="Pill input" />
        <x-ui::input class="w-48" placeholder="Fixed width" aria-label="Fixed width input" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input class="h-10" placeholder="Tall input (h-10)" aria-label="Tall input" />
<x-ui::input class="h-7 text-sm" placeholder="Small input (h-7)" aria-label="Small input" />
<x-ui::input class="rounded-full px-4" placeholder="Pill input" aria-label="Pill input" />
<x-ui::input class="w-48" placeholder="Fixed width" aria-label="Fixed width input" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Native form validation"
    description="Input works inside a plain HTML form. required and type=&quot;email&quot; trigger the browser validation before submit; the submit handler runs only when the data is valid."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-3" x-data="{ sent: false, email: '' }" x-on:submit.prevent="sent = true">
        <x-ui::field>
          <x-ui::field-label for="demo-input-form-email">Email</x-ui::field-label>
          <x-ui::input id="demo-input-form-email" name="email" type="email" required placeholder="you@example.com" x-model="email" />
        </x-ui::field>
        <x-ui::button type="submit" class="w-fit">Notify me</x-ui::button>
        <p class="text-sm text-emerald-600 dark:text-emerald-400" x-show="sent" x-cloak>Queued for <span x-text="email">you@example.com</span>.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-3" x-data="{ sent: false, email: '' }" x-on:submit.prevent="sent = true">
  <x-ui::field>
    <x-ui::field-label for="demo-input-form-email">Email</x-ui::field-label>
    <x-ui::input id="demo-input-form-email" name="email" type="email" required placeholder="you@example.com" x-model="email" />
  </x-ui::field>
  <x-ui::button type="submit" class="w-fit">Notify me</x-ui::button>
  <p class="text-sm text-emerald-600 dark:text-emerald-400" x-show="sent" x-cloak>Queued for <span x-text="email">you@example.com</span>.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::input',
    'description' => 'renders a native input with base field styles.',
    'props' => [
      ['type', 'string', 'text', 'Native input type: text, email, password, number, search, url, tel, file and others.'],
      ['value', 'string', '—', 'Native value attribute; passed through with the attributes.'],
      ['class', 'string', '—', 'Merged with the base classes (height, radius, width, borders).'],
      ['other attributes', 'attributes', '—', 'All native input attributes are passed to the input: id, name, placeholder, required, disabled, readonly, min, max, maxlength, pattern, autocomplete, aria-*, x-model, x-on:*.'],
    ],
    'events' => [
      ['input / change', 'native Event', 'Native input events. Use x-on:input or x-model on the component.'],
    ],
    'notes' => 'Input has no JavaScript of its own. Focus styles use <code>focus-visible</code>; validation errors use <code>aria-invalid=&quot;true&quot;</code>. There are no size variants: change the height or width with Tailwind classes. For icon add-ons and buttons use <code>x-ui::input-group</code>.',
  ])
</div>
