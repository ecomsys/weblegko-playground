@php
$c = app(\App\Content\ContentRepository::class)->demo('textarea')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-textarea"
  :title="$c['examples']['basic-textarea']['title']"
  :description="$c['examples']['basic-textarea']['description'] ?? null"
  :note="$c['examples']['basic-textarea']['note'] ?? null"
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
  id="states-disabled-readonly-invalid"
  :title="$c['examples']['states-disabled-readonly-invalid']['title']"
  :description="$c['examples']['states-disabled-readonly-invalid']['description'] ?? null"
  :note="$c['examples']['states-disabled-readonly-invalid']['note'] ?? null"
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
  id="with-field-and-error"
  :title="$c['examples']['with-field-and-error']['title']"
  :description="$c['examples']['with-field-and-error']['description'] ?? null"
  :note="$c['examples']['with-field-and-error']['note'] ?? null"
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
  id="auto-growing-textarea"
  :title="$c['examples']['auto-growing-textarea']['title']"
  :description="$c['examples']['auto-growing-textarea']['description'] ?? null"
  :note="$c['examples']['auto-growing-textarea']['note'] ?? null"
>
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
  id="live-character-counter"
  :title="$c['examples']['live-character-counter']['title']"
  :description="$c['examples']['live-character-counter']['description'] ?? null"
  :note="$c['examples']['live-character-counter']['note'] ?? null"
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
  id="custom-height-and-resize"
  :title="$c['examples']['custom-height-and-resize']['title']"
  :description="$c['examples']['custom-height-and-resize']['description'] ?? null"
  :note="$c['examples']['custom-height-and-resize']['note'] ?? null"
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
  'demo' => 'textarea',
  'title' => 'x-ui::textarea',
  'props' => [
    ['class', 'string', '—'],
    ['other attributes', 'attributes', '—'],
  ],
  'events' => [
    ['input / change', 'native Event'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
