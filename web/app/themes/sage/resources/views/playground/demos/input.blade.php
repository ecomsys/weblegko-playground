@php
$c = app(\App\Content\ContentRepository::class)->demo('input')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-input-and-types"
  :title="$c['examples']['basic-input-and-types']['title']"
  :description="$c['examples']['basic-input-and-types']['description'] ?? null"
  :note="$c['examples']['basic-input-and-types']['note'] ?? null"
>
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
  id="file-input"
  :title="$c['examples']['file-input']['title']"
  :description="$c['examples']['file-input']['description'] ?? null"
  :note="$c['examples']['file-input']['note'] ?? null"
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
  id="states-disabled-readonly-invalid"
  :title="$c['examples']['states-disabled-readonly-invalid']['title']"
  :description="$c['examples']['states-disabled-readonly-invalid']['description'] ?? null"
  :note="$c['examples']['states-disabled-readonly-invalid']['note'] ?? null"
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
  id="with-field-label-and-error"
  :title="$c['examples']['with-field-label-and-error']['title']"
  :description="$c['examples']['with-field-label-and-error']['description'] ?? null"
  :note="$c['examples']['with-field-label-and-error']['note'] ?? null"
>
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
  id="live-value-and-character-counter"
  :title="$c['examples']['live-value-and-character-counter']['title']"
  :description="$c['examples']['live-value-and-character-counter']['description'] ?? null"
  :note="$c['examples']['live-value-and-character-counter']['note'] ?? null"
>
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
  id="size-shape-and-custom-classes"
  :title="$c['examples']['size-shape-and-custom-classes']['title']"
  :description="$c['examples']['size-shape-and-custom-classes']['description'] ?? null"
  :note="$c['examples']['size-shape-and-custom-classes']['note'] ?? null"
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
  id="native-form-validation"
  :title="$c['examples']['native-form-validation']['title']"
  :description="$c['examples']['native-form-validation']['description'] ?? null"
  :note="$c['examples']['native-form-validation']['note'] ?? null"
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

  <x-playground.example
  id="number-input"
  :title="$c['examples']['number-input']['title']"
  :description="$c['examples']['number-input']['description'] ?? null"
  :note="$c['examples']['number-input']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input type="number" value="12" min="0" max="100" step="1" aria-label="Quantity" />
        <x-ui::input type="number" value="0" min="0" max="10" step="0.5" aria-label="Step 0.5" />
        <x-ui::input type="number" value="5" disabled aria-label="Disabled number" />
        <x-ui::input type="number" value="150" min="0" max="100" aria-invalid="true" aria-label="Invalid number" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input type="number" value="12" min="0" max="100" step="1" aria-label="Quantity" />
<x-ui::input type="number" value="0" min="0" max="10" step="0.5" aria-label="Step 0.5" />
<x-ui::input type="number" value="5" disabled aria-label="Disabled number" />
<x-ui::input type="number" value="150" min="0" max="100" aria-invalid="true" aria-label="Invalid number" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="date-and-time"
  :title="$c['examples']['date-and-time']['title']"
  :description="$c['examples']['date-and-time']['description'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input type="date" value="2026-12-25" aria-label="Date" />
        <x-ui::input type="datetime-local" value="2026-12-25T14:30" aria-label="Datetime" />
        <x-ui::input type="time" value="14:30" aria-label="Time" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input type="date" value="2026-12-25" aria-label="Date" />
<x-ui::input type="datetime-local" value="2026-12-25T14:30" aria-label="Datetime" />
<x-ui::input type="time" value="14:30" aria-label="Time" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="other-types"
  :title="$c['examples']['other-types']['title']"
  :description="$c['examples']['other-types']['description'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input type="color" value="#3b82f6" aria-label="Color" />
        <x-ui::input type="range" min="0" max="100" value="40" aria-label="Range" />
        <x-ui::input type="url" placeholder="https://example.com" aria-label="URL" />
        <x-ui::input type="tel" placeholder="+1 (555) 000-0000" aria-label="Phone" />
        <x-ui::input type="month" value="2026-12" aria-label="Month" />
        <x-ui::input type="week" value="2026-W52" aria-label="Week" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input type="color" value="#3b82f6" aria-label="Color" />
<x-ui::input type="range" min="0" max="100" value="40" aria-label="Range" />
<x-ui::input type="url" placeholder="https://example.com" aria-label="URL" />
<x-ui::input type="tel" placeholder="+1 (555) 000-0000" aria-label="Phone" />
<x-ui::input type="month" value="2026-12" aria-label="Month" />
<x-ui::input type="week" value="2026-W52" aria-label="Week" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'input',
  'title' => 'x-ui::input',
  'props' => [
    ['type', 'string', 'text'],
    ['value', 'string', '—'],
    ['class', 'string', '—'],
    ['other attributes', 'attributes', '—'],
  ],
  'events' => [
    ['input / change', 'native Event'],
  ],
])
</div>
