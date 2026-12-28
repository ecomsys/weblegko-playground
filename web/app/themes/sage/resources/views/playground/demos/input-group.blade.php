@php
$c = app(\App\Content\ContentRepository::class)->demo('input-group')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="leading-icon"
  :title="$c['examples']['leading-icon']['title']"
  :description="$c['examples']['leading-icon']['description'] ?? null"
  :note="$c['examples']['leading-icon']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::input-group class="max-w-sm">
        <x-ui::input-group-addon>
          <x-ui::icon name="search" />
        </x-ui::input-group-addon>
        <x-ui::input-group-input placeholder="Search components..." aria-label="Search components" />
      </x-ui::input-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group class="max-w-sm">
  <x-ui::input-group-addon>
    <x-ui::icon name="search" />
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Search components..." aria-label="Search components" />
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="text-prefix-and-suffix"
  :title="$c['examples']['text-prefix-and-suffix']['title']"
  :description="$c['examples']['text-prefix-and-suffix']['description'] ?? null"
  :note="$c['examples']['text-prefix-and-suffix']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input-group>
          <x-ui::input-group-addon>
            <x-ui::input-group-text>https://</x-ui::input-group-text>
          </x-ui::input-group-addon>
          <x-ui::input-group-input placeholder="example.com" aria-label="Website address" />
        </x-ui::input-group>
        <x-ui::input-group>
          <x-ui::input-group-input placeholder="username" aria-label="Username" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-text>@example.com</x-ui::input-group-text>
          </x-ui::input-group-addon>
        </x-ui::input-group>
        <x-ui::input-group>
          <x-ui::input-group-input type="number" value="120" aria-label="Amount" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-text>USD</x-ui::input-group-text>
          </x-ui::input-group-addon>
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group>
  <x-ui::input-group-addon>
    <x-ui::input-group-text>https://</x-ui::input-group-text>
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="example.com" aria-label="Website address" />
</x-ui::input-group>

<x-ui::input-group>
  <x-ui::input-group-input placeholder="username" aria-label="Username" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-text>@example.com</x-ui::input-group-text>
  </x-ui::input-group-addon>
</x-ui::input-group>

<x-ui::input-group>
  <x-ui::input-group-input type="number" value="120" aria-label="Amount" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-text>USD</x-ui::input-group-text>
  </x-ui::input-group-addon>
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="keyboard-shortcut-hint"
  :title="$c['examples']['keyboard-shortcut-hint']['title']"
  :description="$c['examples']['keyboard-shortcut-hint']['description'] ?? null"
  :note="$c['examples']['keyboard-shortcut-hint']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::input-group class="max-w-sm">
        <x-ui::input-group-addon>
          <x-ui::icon name="search" />
        </x-ui::input-group-addon>
        <x-ui::input-group-input placeholder="Search documentation" aria-label="Search documentation" />
        <x-ui::input-group-addon align="inline-end">
          <x-ui::kbd>⌘</x-ui::kbd>
          <x-ui::kbd>K</x-ui::kbd>
        </x-ui::input-group-addon>
      </x-ui::input-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group class="max-w-sm">
  <x-ui::input-group-addon>
    <x-ui::icon name="search" />
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Search documentation" aria-label="Search documentation" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::kbd>⌘</x-ui::kbd>
    <x-ui::kbd>K</x-ui::kbd>
  </x-ui::input-group-addon>
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="inline-button"
  :title="$c['examples']['inline-button']['title']"
  :description="$c['examples']['inline-button']['description'] ?? null"
  :note="$c['examples']['inline-button']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input-group>
          <x-ui::input-group-input placeholder="Message" aria-label="Message" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-button aria-label="Send message">
              <x-ui::icon name="arrow-up" />
            </x-ui::input-group-button>
          </x-ui::input-group-addon>
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group>
  <x-ui::input-group-input placeholder="Message" aria-label="Message" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-button aria-label="Send message">
      <x-ui::icon name="arrow-up" />
    </x-ui::input-group-button>
  </x-ui::input-group-addon>
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="textarea-with-live-counter"
  :title="$c['examples']['textarea-with-live-counter']['title']"
  :description="$c['examples']['textarea-with-live-counter']['description'] ?? null"
  :note="$c['examples']['textarea-with-live-counter']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-sm" x-data="{ text: '' }">
        <x-ui::input-group>
          <x-ui::input-group-textarea x-model="text" maxlength="200" rows="3" placeholder="Write a message..." aria-label="Message"></x-ui::input-group-textarea>
          <x-ui::input-group-addon align="block-end">
            <x-ui::input-group-text><span x-text="text.length">0</span> / 200</x-ui::input-group-text>
            <x-ui::input-group-button class="ml-auto" aria-label="Send message">
              <x-ui::icon name="arrow-up" />
            </x-ui::input-group-button>
          </x-ui::input-group-addon>
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-sm" x-data="{ text: '' }">
  <x-ui::input-group>
    <x-ui::input-group-textarea x-model="text" maxlength="200" rows="3" placeholder="Write a message..." aria-label="Message"></x-ui::input-group-textarea>
    <x-ui::input-group-addon align="block-end">
      <x-ui::input-group-text><span x-text="text.length">0</span> / 200</x-ui::input-group-text>
      <x-ui::input-group-button class="ml-auto" aria-label="Send message">
        <x-ui::icon name="arrow-up" />
      </x-ui::input-group-button>
    </x-ui::input-group-addon>
  </x-ui::input-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="block-start-addon"
  :title="$c['examples']['block-start-addon']['title']"
  :description="$c['examples']['block-start-addon']['description'] ?? null"
  :note="$c['examples']['block-start-addon']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::input-group class="max-w-sm">
        <x-ui::input-group-addon align="block-start">
          <x-ui::input-group-text>Payment details</x-ui::input-group-text>
        </x-ui::input-group-addon>
        <x-ui::input-group-input placeholder="Card number" aria-label="Card number" />
      </x-ui::input-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group class="max-w-sm">
  <x-ui::input-group-addon align="block-start">
    <x-ui::input-group-text>Payment details</x-ui::input-group-text>
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Card number" aria-label="Card number" />
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="invalid-and-disabled"
  :title="$c['examples']['invalid-and-disabled']['title']"
  :description="$c['examples']['invalid-and-disabled']['description'] ?? null"
  :note="$c['examples']['invalid-and-disabled']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input-group>
          <x-ui::input-group-input placeholder="you@example.com" aria-invalid="true" aria-label="Invalid email" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-text>Error</x-ui::input-group-text>
          </x-ui::input-group-addon>
        </x-ui::input-group>
        <x-ui::input-group>
          <x-ui::input-group-addon>
            <x-ui::input-group-text>https://</x-ui::input-group-text>
          </x-ui::input-group-addon>
          <x-ui::input-group-input placeholder="Disabled input" disabled aria-label="Disabled website address" />
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group>
  <x-ui::input-group-input placeholder="you@example.com" aria-invalid="true" aria-label="Invalid email" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-text>Error</x-ui::input-group-text>
  </x-ui::input-group-addon>
</x-ui::input-group>

<x-ui::input-group>
  <x-ui::input-group-addon>
    <x-ui::input-group-text>https://</x-ui::input-group-text>
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Disabled input" disabled aria-label="Disabled website address" />
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'input-group',
  'title' => 'x-ui::input-group',
  'props' => [
    ['class', 'string', '—'],
    ['other attributes', 'attributes', '—'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
