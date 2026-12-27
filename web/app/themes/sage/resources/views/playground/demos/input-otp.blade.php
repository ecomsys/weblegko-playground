<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Input OTP collects a one-time code in separate character slots. A single hidden input receives typing, pasting and keyboard navigation, so screen readers and password managers treat it as one field.
  </p>

  <x-playground.example
    title="Basic one-time code"
    description="Set maxLength to the code length and add one Input OTP Slot per character inside an Input OTP Group. The hidden input has a label and autocomplete=&quot;one-time-code&quot; for mobile code autofill."
    note="The event <code>ui-input-otp-change</code> contains the current <code>value</code>. Empty slots show a caret in the active slot while the field is focused. Typing, pasting a full code (which replaces the value) and Backspace work.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ code: '' }" x-on:ui-input-otp-change="code = $event.detail.value">
        <x-ui::label for="demo-otp">One-time code</x-ui::label>
        <x-ui::input-otp id="demo-otp" name="otp" :max-length="6" pattern="[0-9]*" x-on:ui-input-otp-change="code = $event.detail.value">
          <x-ui::input-otp-group>
            <x-ui::input-otp-slot :index="0" />
            <x-ui::input-otp-slot :index="1" />
            <x-ui::input-otp-slot :index="2" />
            <x-ui::input-otp-slot :index="3" />
            <x-ui::input-otp-slot :index="4" />
            <x-ui::input-otp-slot :index="5" />
          </x-ui::input-otp-group>
        </x-ui::input-otp>
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="code || '—'">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ code: '' }" x-on:ui-input-otp-change="code = $event.detail.value">
  <x-ui::label for="demo-otp">One-time code</x-ui::label>
  <x-ui::input-otp id="demo-otp" name="otp" :max-length="6" pattern="[0-9]*" x-on:ui-input-otp-change="code = $event.detail.value">
    <x-ui::input-otp-group>
      <x-ui::input-otp-slot :index="0" />
      <x-ui::input-otp-slot :index="1" />
      <x-ui::input-otp-slot :index="2" />
      <x-ui::input-otp-slot :index="3" />
      <x-ui::input-otp-slot :index="4" />
      <x-ui::input-otp-slot :index="5" />
    </x-ui::input-otp-group>
  </x-ui::input-otp>
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="code || '—'">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With separator"
    description="Split a six-digit code into two groups of three with Input OTP Separator. This makes long codes easier to read on narrow screens."
    >
    <x-slot:preview>
      <div class="max-w-sm">
        <x-ui::input-otp name="otp-split" value="123456" :max-length="6" pattern="[0-9]*" label="Six-digit verification code">
          <x-ui::input-otp-group>
            <x-ui::input-otp-slot :index="0" />
            <x-ui::input-otp-slot :index="1" />
            <x-ui::input-otp-slot :index="2" />
          </x-ui::input-otp-group>
          <x-ui::input-otp-separator />
          <x-ui::input-otp-group>
            <x-ui::input-otp-slot :index="3" />
            <x-ui::input-otp-slot :index="4" />
            <x-ui::input-otp-slot :index="5" />
          </x-ui::input-otp-group>
        </x-ui::input-otp>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-otp name="otp-split" value="123456" :max-length="6" pattern="[0-9]*" label="Six-digit verification code">
  <x-ui::input-otp-group>
    <x-ui::input-otp-slot :index="0" />
    <x-ui::input-otp-slot :index="1" />
    <x-ui::input-otp-slot :index="2" />
  </x-ui::input-otp-group>
  <x-ui::input-otp-separator />
  <x-ui::input-otp-group>
    <x-ui::input-otp-slot :index="3" />
    <x-ui::input-otp-slot :index="4" />
    <x-ui::input-otp-slot :index="5" />
  </x-ui::input-otp-group>
</x-ui::input-otp>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Pattern and length"
    description="maxLength sets the number of accepted characters. pattern is a regular expression tested on each character; numeric mode is the default, and this example accepts letters and digits for a 4-character code."
    note="Use a simple character pattern such as <code>[0-9]*</code> or <code>[a-zA-Z0-9]</code>. Invalid characters are removed on input and paste.">
    <x-slot:preview>
      <div class="max-w-sm">
        <x-ui::input-otp name="otp-4" :max-length="4" value="ab12" pattern="[a-zA-Z0-9]" input-mode="text" label="Four-character promo code">
          <x-ui::input-otp-group>
            <x-ui::input-otp-slot :index="0" />
            <x-ui::input-otp-slot :index="1" />
            <x-ui::input-otp-slot :index="2" />
            <x-ui::input-otp-slot :index="3" />
          </x-ui::input-otp-group>
        </x-ui::input-otp>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-otp name="otp-4" :max-length="4" value="ab12" pattern="[a-zA-Z0-9]" input-mode="text" label="Four-character promo code">
  <x-ui::input-otp-group>
    <x-ui::input-otp-slot :index="0" />
    <x-ui::input-otp-slot :index="1" />
    <x-ui::input-otp-slot :index="2" />
    <x-ui::input-otp-slot :index="3" />
  </x-ui::input-otp-group>
</x-ui::input-otp>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled and invalid"
    description="A disabled code is dimmed and ignores clicks. An invalid code shows the destructive border on every slot and the ring on the active slot. Wrap it in Field with an error message for validation."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::field data-disabled="true">
          <x-ui::field-label for="demo-otp-disabled">Disabled code</x-ui::field-label>
          <x-ui::input-otp id="demo-otp-disabled" value="123" disabled pattern="[0-9]*" label="Disabled one-time code">
            <x-ui::input-otp-group>
              <x-ui::input-otp-slot :index="0" />
              <x-ui::input-otp-slot :index="1" />
              <x-ui::input-otp-slot :index="2" />
              <x-ui::input-otp-slot :index="3" />
              <x-ui::input-otp-slot :index="4" />
              <x-ui::input-otp-slot :index="5" />
            </x-ui::input-otp-group>
          </x-ui::input-otp>
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-otp-invalid">Verification code</x-ui::field-label>
          <x-ui::input-otp id="demo-otp-invalid" value="123" invalid pattern="[0-9]*" label="Verification code">
            <x-ui::input-otp-group>
              <x-ui::input-otp-slot :index="0" />
              <x-ui::input-otp-slot :index="1" />
              <x-ui::input-otp-slot :index="2" />
              <x-ui::input-otp-slot :index="3" />
              <x-ui::input-otp-slot :index="4" />
              <x-ui::input-otp-slot :index="5" />
            </x-ui::input-otp-group>
          </x-ui::input-otp>
          <x-ui::field-error :errors="['Enter all six digits.']" />
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field data-disabled="true">
  <x-ui::field-label for="demo-otp-disabled">Disabled code</x-ui::field-label>
  <x-ui::input-otp id="demo-otp-disabled" value="123" disabled pattern="[0-9]*" label="Disabled one-time code">
    <x-ui::input-otp-group>
      <x-ui::input-otp-slot :index="0" />
      <x-ui::input-otp-slot :index="1" />
      <x-ui::input-otp-slot :index="2" />
      <x-ui::input-otp-slot :index="3" />
      <x-ui::input-otp-slot :index="4" />
      <x-ui::input-otp-slot :index="5" />
    </x-ui::input-otp-group>
  </x-ui::input-otp>
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-otp-invalid">Verification code</x-ui::field-label>
  <x-ui::input-otp id="demo-otp-invalid" value="123" invalid pattern="[0-9]*" label="Verification code">
    <x-ui::input-otp-group>
      <x-ui::input-otp-slot :index="0" />
      <x-ui::input-otp-slot :index="1" />
      <x-ui::input-otp-slot :index="2" />
      <x-ui::input-otp-slot :index="3" />
      <x-ui::input-otp-slot :index="4" />
      <x-ui::input-otp-slot :index="5" />
    </x-ui::input-otp-group>
  </x-ui::input-otp>
  <x-ui::field-error :errors="['Enter all six digits.']" />
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom slot size"
    description="Slots are 2.25rem squares by default. Add classes to Input OTP Slot to make them larger for touch input or smaller for dense layouts."
    >
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-6">
        <x-ui::input-otp name="otp-large" value="12" :max-length="4" pattern="[0-9]*" label="Large code">
          <x-ui::input-otp-group>
            <x-ui::input-otp-slot :index="0" class="size-10 text-base" />
            <x-ui::input-otp-slot :index="1" class="size-10 text-base" />
            <x-ui::input-otp-slot :index="2" class="size-10 text-base" />
            <x-ui::input-otp-slot :index="3" class="size-10 text-base" />
          </x-ui::input-otp-group>
        </x-ui::input-otp>
        <x-ui::input-otp name="otp-small" value="34" :max-length="4" pattern="[0-9]*" label="Small code">
          <x-ui::input-otp-group>
            <x-ui::input-otp-slot :index="0" class="size-7 text-xs" />
            <x-ui::input-otp-slot :index="1" class="size-7 text-xs" />
            <x-ui::input-otp-slot :index="2" class="size-7 text-xs" />
            <x-ui::input-otp-slot :index="3" class="size-7 text-xs" />
          </x-ui::input-otp-group>
        </x-ui::input-otp>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-otp name="otp-large" value="12" :max-length="4" pattern="[0-9]*" label="Large code">
  <x-ui::input-otp-group>
    <x-ui::input-otp-slot :index="0" class="size-10 text-base" />
    <x-ui::input-otp-slot :index="1" class="size-10 text-base" />
    <x-ui::input-otp-slot :index="2" class="size-10 text-base" />
    <x-ui::input-otp-slot :index="3" class="size-10 text-base" />
  </x-ui::input-otp-group>
</x-ui::input-otp>

<x-ui::input-otp name="otp-small" value="34" :max-length="4" pattern="[0-9]*" label="Small code">
  <x-ui::input-otp-group>
    <x-ui::input-otp-slot :index="0" class="size-7 text-xs" />
    <x-ui::input-otp-slot :index="1" class="size-7 text-xs" />
    <x-ui::input-otp-slot :index="2" class="size-7 text-xs" />
    <x-ui::input-otp-slot :index="3" class="size-7 text-xs" />
  </x-ui::input-otp-group>
</x-ui::input-otp>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="In a form"
    description="The component renders a hidden input with the name and a bound value, so the code submits with a form. This example shows the value read from FormData."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label for="demo-otp-form">One-time code</x-ui::field-label>
          <x-ui::input-otp id="demo-otp-form" name="code" value="123456" :max-length="6" pattern="[0-9]*" label="One-time code">
            <x-ui::input-otp-group>
              <x-ui::input-otp-slot :index="0" />
              <x-ui::input-otp-slot :index="1" />
              <x-ui::input-otp-slot :index="2" />
              <x-ui::input-otp-slot :index="3" />
              <x-ui::input-otp-slot :index="4" />
              <x-ui::input-otp-slot :index="5" />
            </x-ui::input-otp-group>
          </x-ui::input-otp>
          <x-ui::field-description>Enter the six digits from your authenticator app.</x-ui::field-description>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Verify</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label for="demo-otp-form">One-time code</x-ui::field-label>
    <x-ui::input-otp id="demo-otp-form" name="code" value="123456" :max-length="6" pattern="[0-9]*" label="One-time code">
      <x-ui::input-otp-group>
        <x-ui::input-otp-slot :index="0" />
        <x-ui::input-otp-slot :index="1" />
        <x-ui::input-otp-slot :index="2" />
        <x-ui::input-otp-slot :index="3" />
        <x-ui::input-otp-slot :index="4" />
        <x-ui::input-otp-slot :index="5" />
      </x-ui::input-otp-group>
    </x-ui::input-otp>
    <x-ui::field-description>Enter the six digits from your authenticator app.</x-ui::field-description>
  </x-ui::field>
  <x-ui::button type="submit" variant="outline" class="w-fit">Verify</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::input-otp',
    'description' => 'renders one hidden input and visible slots for a one-time code.',
    'props' => [
      ['maxLength', 'int', '6', 'Number of characters and slots.'],
      ['value', 'string|null', 'null', 'Initial code value.'],
      ['name', 'string|null', 'null', 'Form field name for the hidden input.'],
      ['id', 'string|null', 'null', 'Id of the hidden input; connect a label with for.'],
      ['pattern', 'string|null', 'null', 'Regular expression for one allowed character (for example [0-9]*). Invalid characters are removed.'],
      ['inputMode', 'string', 'numeric', 'Native inputmode for the hidden input.'],
      ['autocomplete', 'string', 'one-time-code', 'Native autocomplete token for code autofill.'],
      ['label', 'string', 'One-time code', 'aria-label for the hidden input.'],
      ['disabled', 'bool', 'false', 'Blocks input and focus.'],
      ['invalid', 'bool', 'false', 'Sets data-invalid and the destructive styling.'],
    ],
    'events' => [
      ['ui-input-otp-change', '{ value: string }', 'Dispatched when the value changes. Bubbles.'],
    ],
    'slots' => [
      ['default', 'Input OTP Group elements with Input OTP Slot components and optional Input OTP Separator.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::input-otp-group</code> — flex row of slots.</li>
        <li><code>x-ui::input-otp-slot</code> — visible character cell; prop <code>index</code> (0-based). Set size classes here (default <code>size-9</code>).</li>
        <li><code>x-ui::input-otp-separator</code> — separator between groups.</li>
      </ul>
      <p class="mt-2">The hidden input covers the slots (<code>opacity-0</code>) and handles typing, paste, Arrow keys, Home, End and Backspace. Clicking anywhere in the component focuses it. The hidden input has <code>aria-label</code> and <code>aria-invalid</code>. There is no <code>required</code> validation on the hidden input: validate the code in your form logic.</p>',
  ])
</div>
