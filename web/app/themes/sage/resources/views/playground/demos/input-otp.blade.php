@php
$c = app(\App\Content\ContentRepository::class)->demo('input-otp')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-one-time-code"
  :title="$c['examples']['basic-one-time-code']['title']"
  :description="$c['examples']['basic-one-time-code']['description'] ?? null"
  :note="$c['examples']['basic-one-time-code']['note'] ?? null"
>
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
  id="with-separator"
  :title="$c['examples']['with-separator']['title']"
  :description="$c['examples']['with-separator']['description'] ?? null"
  :note="$c['examples']['with-separator']['note'] ?? null"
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
  id="pattern-and-length"
  :title="$c['examples']['pattern-and-length']['title']"
  :description="$c['examples']['pattern-and-length']['description'] ?? null"
  :note="$c['examples']['pattern-and-length']['note'] ?? null"
>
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
  id="disabled-and-invalid"
  :title="$c['examples']['disabled-and-invalid']['title']"
  :description="$c['examples']['disabled-and-invalid']['description'] ?? null"
  :note="$c['examples']['disabled-and-invalid']['note'] ?? null"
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
  id="custom-slot-size"
  :title="$c['examples']['custom-slot-size']['title']"
  :description="$c['examples']['custom-slot-size']['description'] ?? null"
  :note="$c['examples']['custom-slot-size']['note'] ?? null"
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
  id="in-a-form"
  :title="$c['examples']['in-a-form']['title']"
  :description="$c['examples']['in-a-form']['description'] ?? null"
  :note="$c['examples']['in-a-form']['note'] ?? null"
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
  'demo' => 'input-otp',
  'title' => 'x-ui::input-otp',
  'props' => [
    ['class', 'string', '—'],
    ['maxLength', 'int', '6'],
    ['value', 'string|null', 'null'],
    ['name', 'string|null', 'null'],
    ['id', 'string|null', 'null'],
    ['pattern', 'string|null', 'null'],
    ['inputMode', 'string', 'numeric'],
    ['autocomplete', 'string', 'one-time-code'],
    ['label', 'string', 'One-time code'],
    ['disabled', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
  ],
  'events' => [
    ['ui-input-otp-change', '{ value: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
