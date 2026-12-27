<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Textarea is a native multi-line field. It grows with its content thanks to <code>field-sizing-content</code>, starts at a minimum height and accepts all native attributes and Alpine directives.
  </p>

  <x-playground.example
    title="Basic textarea"
    description="Set rows for the initial height, placeholder for a hint, and put the initial value inside the component slot."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::textarea placeholder="Type your message here." rows="4" aria-label="Message"></x-ui::textarea>
        <x-ui::textarea rows="2" aria-label="Prefilled message">Thanks for the update — I will review it today.</x-ui::textarea>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::textarea placeholder="Type your message here." rows="4" aria-label="Message"></x-ui::textarea>
<x-ui::textarea rows="2" aria-label="Prefilled message">Thanks for the update — I will review it today.</x-ui::textarea>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="States: disabled, readonly, invalid"
    description="Disabled dims the field and blocks editing. readOnly keeps the text readable and selectable. aria-invalid=&quot;true&quot; shows the destructive border and ring."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::textarea disabled placeholder="Disabled textarea" aria-label="Disabled textarea"></x-ui::textarea>
        <x-ui::textarea readonly aria-label="Read-only textarea">This text cannot be edited.</x-ui::textarea>
        <x-ui::textarea aria-invalid="true" placeholder="Invalid textarea" aria-label="Invalid textarea"></x-ui::textarea>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::textarea disabled placeholder="Disabled textarea" aria-label="Disabled textarea"></x-ui::textarea>
<x-ui::textarea readonly aria-label="Read-only textarea">This text cannot be edited.</x-ui::textarea>
<x-ui::textarea aria-invalid="true" placeholder="Invalid textarea" aria-label="Invalid textarea"></x-ui::textarea>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With Field and error"
    description="Compose Textarea with Field to add a label, description and validation message. The error text is announced with role=&quot;alert&quot;."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-5">
        <x-ui::field>
          <x-ui::field-label for="demo-textarea-bio">Bio</x-ui::field-label>
          <x-ui::textarea id="demo-textarea-bio" rows="3" placeholder="Tell us about yourself."></x-ui::textarea>
          <x-ui::field-description>You can update this later.</x-ui::field-description>
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-textarea-comment">Comment</x-ui::field-label>
          <x-ui::textarea id="demo-textarea-comment" rows="3" aria-invalid="true" placeholder="Your comment"></x-ui::textarea>
          <x-ui::field-error :errors="['Comment cannot be empty.']" />
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field>
  <x-ui::field-label for="demo-textarea-bio">Bio</x-ui::field-label>
  <x-ui::textarea id="demo-textarea-bio" rows="3" placeholder="Tell us about yourself."></x-ui::textarea>
  <x-ui::field-description>You can update this later.</x-ui::field-description>
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-textarea-comment">Comment</x-ui::field-label>
  <x-ui::textarea id="demo-textarea-comment" rows="3" aria-invalid="true" placeholder="Your comment"></x-ui::textarea>
  <x-ui::field-error :errors="['Comment cannot be empty.']" />
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Auto-growing textarea"
    description="The base class field-sizing-content lets the textarea grow as the text wraps. Add the text in the example to see it resize without scrollbars."
    note="<code>field-sizing-content</code> is supported in Chromium browsers. In other browsers the textarea falls back to a normal scrollable box with the <code>rows</code> height.">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::textarea placeholder="Start typing a long message..." aria-label="Auto-growing message"></x-ui::textarea>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::textarea placeholder="Start typing a long message..." aria-label="Auto-growing message"></x-ui::textarea>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Live character counter"
    description="Bind the textarea with x-model and maxlength to show the live length. Use the same pattern to show a preview or to enable a submit button only when text exists."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-2" x-data="{ text: '' }">
        <x-ui::label for="demo-textarea-counter">Description</x-ui::label>
        <x-ui::textarea id="demo-textarea-counter" x-model="text" maxlength="120" rows="3" placeholder="Write a short description..." aria-label="Description"></x-ui::textarea>
        <p class="text-right text-sm text-muted-foreground"><span x-text="text.length">0</span> / 120</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-2" x-data="{ text: '' }">
  <x-ui::label for="demo-textarea-counter">Description</x-ui::label>
  <x-ui::textarea id="demo-textarea-counter" x-model="text" maxlength="120" rows="3" placeholder="Write a short description..." aria-label="Description"></x-ui::textarea>
  <p class="text-right text-sm text-muted-foreground"><span x-text="text.length">0</span> / 120</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom height and resize"
    description="Override the minimum height with a min-h-* class. The textarea uses the browser resize handle by default; add resize-none or resize-y to change that."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-3">
        <x-ui::textarea class="min-h-32" placeholder="Tall textarea (min-h-32)" aria-label="Tall textarea"></x-ui::textarea>
        <x-ui::textarea class="resize-none" placeholder="No resize handle" aria-label="No-resize textarea"></x-ui::textarea>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::textarea class="min-h-32" placeholder="Tall textarea (min-h-32)" aria-label="Tall textarea"></x-ui::textarea>
<x-ui::textarea class="resize-none" placeholder="No resize handle" aria-label="No-resize textarea"></x-ui::textarea>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::textarea',
    'description' => 'renders a native textarea with base field styles.',
    'props' => [
      ['class', 'string', '—', 'Merged with the base classes (height, resize, width).'],
      ['other attributes', 'attributes', '—', 'All native textarea attributes: id, name, rows, placeholder, maxlength, required, disabled, readonly, aria-*, x-model, x-on:*.'],
    ],
    'slots' => [
      ['default', 'Initial text content of the textarea.'],
    ],
    'events' => [
      ['input / change', 'native Event', 'Native textarea events. Use x-on:input or x-model.'],
    ],
    'notes' => 'Textarea has no JavaScript of its own. It uses <code>field-sizing-content</code> and <code>min-h-16</code>, so it grows with content. Validation errors use <code>aria-invalid=&quot;true&quot;</code>. For add-ons and buttons use <code>x-ui::input-group-textarea</code>.',
  ])
</div>
