@php
$c = app(\App\Content\ContentRepository::class)->demo('radio-group')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-group"
  :title="$c['examples']['basic-group']['title']"
  :description="$c['examples']['basic-group']['description'] ?? null"
  :note="$c['examples']['basic-group']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::radio-group name="demo-radio-density" value="comfortable" class="max-w-sm">
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="default" id="demo-radio-default" />
          <x-ui::label for="demo-radio-default">Default</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="comfortable" id="demo-radio-comfortable" />
          <x-ui::label for="demo-radio-comfortable">Comfortable</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="compact" id="demo-radio-compact" />
          <x-ui::label for="demo-radio-compact">Compact</x-ui::label>
        </div>
      </x-ui::radio-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-density" value="comfortable" class="max-w-sm">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="default" id="demo-radio-default" />
    <x-ui::label for="demo-radio-default">Default</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="comfortable" id="demo-radio-comfortable" />
    <x-ui::label for="demo-radio-comfortable">Comfortable</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="compact" id="demo-radio-compact" />
    <x-ui::label for="demo-radio-compact">Compact</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="states"
  :title="$c['examples']['states']['title']"
  :description="$c['examples']['states']['description'] ?? null"
  :note="$c['examples']['states']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-5">
        <div class="grid gap-2">
          <p class="text-sm font-medium">Checked, unchecked and disabled</p>
          <x-ui::radio-group name="demo-radio-states" value="checked" orientation="horizontal">
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="unchecked" id="demo-radio-state-unchecked" />
              <x-ui::label for="demo-radio-state-unchecked">Unchecked</x-ui::label>
            </div>
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="checked" id="demo-radio-state-checked" />
              <x-ui::label for="demo-radio-state-checked">Checked</x-ui::label>
            </div>
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="disabled" id="demo-radio-state-disabled" disabled />
              <x-ui::label for="demo-radio-state-disabled">Disabled</x-ui::label>
            </div>
          </x-ui::radio-group>
        </div>
        <div class="grid gap-2">
          <p class="text-sm font-medium">Disabled checked</p>
          <x-ui::radio-group name="demo-radio-states-locked" value="locked" orientation="horizontal">
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="locked" id="demo-radio-state-locked" disabled />
              <x-ui::label for="demo-radio-state-locked">Locked (selected, disabled)</x-ui::label>
            </div>
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="open" id="demo-radio-state-open" />
              <x-ui::label for="demo-radio-state-open">Open</x-ui::label>
            </div>
          </x-ui::radio-group>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-5">
  <div class="grid gap-2">
    <p class="text-sm font-medium">Checked, unchecked and disabled</p>
    <x-ui::radio-group name="demo-radio-states" value="checked" orientation="horizontal">
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="unchecked" id="demo-radio-state-unchecked" />
        <x-ui::label for="demo-radio-state-unchecked">Unchecked</x-ui::label>
      </div>
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="checked" id="demo-radio-state-checked" />
        <x-ui::label for="demo-radio-state-checked">Checked</x-ui::label>
      </div>
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="disabled" id="demo-radio-state-disabled" disabled />
        <x-ui::label for="demo-radio-state-disabled">Disabled</x-ui::label>
      </div>
    </x-ui::radio-group>
  </div>
  <div class="grid gap-2">
    <p class="text-sm font-medium">Disabled checked</p>
    <x-ui::radio-group name="demo-radio-states-locked" value="locked" orientation="horizontal">
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="locked" id="demo-radio-state-locked" disabled />
        <x-ui::label for="demo-radio-state-locked">Locked (selected, disabled)</x-ui::label>
      </div>
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="open" id="demo-radio-state-open" />
        <x-ui::label for="demo-radio-state-open">Open</x-ui::label>
      </div>
    </x-ui::radio-group>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="horizontal-and-vertical-orientation"
  :title="$c['examples']['horizontal-and-vertical-orientation']['title']"
  :description="$c['examples']['horizontal-and-vertical-orientation']['description'] ?? null"
  :note="$c['examples']['horizontal-and-vertical-orientation']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-6">
        <x-ui::radio-group name="demo-radio-layout-row" value="card" orientation="horizontal" class="max-w-lg">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="list" id="demo-radio-row-list" />
            <x-ui::label for="demo-radio-row-list">List</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="card" id="demo-radio-row-card" />
            <x-ui::label for="demo-radio-row-card">Card</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="table" id="demo-radio-row-table" />
            <x-ui::label for="demo-radio-row-table">Table</x-ui::label>
          </div>
        </x-ui::radio-group>

        <x-ui::radio-group name="demo-radio-layout-grid" value="m" class="grid-cols-2 sm:grid-cols-4">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="s" id="demo-radio-grid-s" />
            <x-ui::label for="demo-radio-grid-s">Small</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="m" id="demo-radio-grid-m" />
            <x-ui::label for="demo-radio-grid-m">Medium</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="l" id="demo-radio-grid-l" />
            <x-ui::label for="demo-radio-grid-l">Large</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="xl" id="demo-radio-grid-xl" />
            <x-ui::label for="demo-radio-grid-xl">Extra large</x-ui::label>
          </div>
        </x-ui::radio-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-layout-row" value="card" orientation="horizontal" class="max-w-lg">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="list" id="demo-radio-row-list" />
    <x-ui::label for="demo-radio-row-list">List</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="card" id="demo-radio-row-card" />
    <x-ui::label for="demo-radio-row-card">Card</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="table" id="demo-radio-row-table" />
    <x-ui::label for="demo-radio-row-table">Table</x-ui::label>
  </div>
</x-ui::radio-group>

<x-ui::radio-group name="demo-radio-layout-grid" value="m" class="grid-cols-2 sm:grid-cols-4">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="s" id="demo-radio-grid-s" />
    <x-ui::label for="demo-radio-grid-s">Small</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="m" id="demo-radio-grid-m" />
    <x-ui::label for="demo-radio-grid-m">Medium</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="l" id="demo-radio-grid-l" />
    <x-ui::label for="demo-radio-grid-l">Large</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="xl" id="demo-radio-grid-xl" />
    <x-ui::label for="demo-radio-grid-xl">Extra large</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-items"
  :title="$c['examples']['disabled-items']['title']"
  :description="$c['examples']['disabled-items']['description'] ?? null"
  :note="$c['examples']['disabled-items']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::radio-group name="demo-radio-plan" value="starter" class="max-w-sm">
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="free" id="demo-radio-free" />
          <x-ui::label for="demo-radio-free">Free</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="starter" id="demo-radio-starter" />
          <x-ui::label for="demo-radio-starter">Starter</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="pro" id="demo-radio-pro" disabled />
          <x-ui::label for="demo-radio-pro">Pro (coming soon)</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="enterprise" id="demo-radio-enterprise" disabled />
          <x-ui::label for="demo-radio-enterprise">Enterprise (contact sales)</x-ui::label>
        </div>
      </x-ui::radio-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-plan" value="starter" class="max-w-sm">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="free" id="demo-radio-free" />
    <x-ui::label for="demo-radio-free">Free</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="starter" id="demo-radio-starter" />
    <x-ui::label for="demo-radio-starter">Starter</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="pro" id="demo-radio-pro" disabled />
    <x-ui::label for="demo-radio-pro">Pro (coming soon)</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="enterprise" id="demo-radio-enterprise" disabled />
    <x-ui::label for="demo-radio-enterprise">Enterprise (contact sales)</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="with-field-set-and-descriptions"
  :title="$c['examples']['with-field-set-and-descriptions']['title']"
  :description="$c['examples']['with-field-set-and-descriptions']['description'] ?? null"
  :note="$c['examples']['with-field-set-and-descriptions']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::field-set class="max-w-md">
        <x-ui::field-legend variant="label">Workspace visibility</x-ui::field-legend>
        <x-ui::field-group>
          <x-ui::radio-group name="demo-radio-visibility" value="private">
            <x-ui::field orientation="horizontal">
              <x-ui::radio-group-item id="demo-radio-vis-private" value="private" />
              <x-ui::field-content>
                <x-ui::field-label for="demo-radio-vis-private">Private</x-ui::field-label>
                <x-ui::field-description>Only invited members can see the workspace.</x-ui::field-description>
              </x-ui::field-content>
            </x-ui::field>
            <x-ui::field orientation="horizontal">
              <x-ui::radio-group-item id="demo-radio-vis-public" value="public" />
              <x-ui::field-content>
                <x-ui::field-label for="demo-radio-vis-public">Public</x-ui::field-label>
                <x-ui::field-description>Anyone with the link can view the workspace.</x-ui::field-description>
              </x-ui::field-content>
            </x-ui::field>
          </x-ui::radio-group>
        </x-ui::field-group>
      </x-ui::field-set>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-set class="max-w-md">
  <x-ui::field-legend variant="label">Workspace visibility</x-ui::field-legend>
  <x-ui::field-group>
    <x-ui::radio-group name="demo-radio-visibility" value="private">
      <x-ui::field orientation="horizontal">
        <x-ui::radio-group-item id="demo-radio-vis-private" value="private" />
        <x-ui::field-content>
          <x-ui::field-label for="demo-radio-vis-private">Private</x-ui::field-label>
          <x-ui::field-description>Only invited members can see the workspace.</x-ui::field-description>
        </x-ui::field-content>
      </x-ui::field>
      <x-ui::field orientation="horizontal">
        <x-ui::radio-group-item id="demo-radio-vis-public" value="public" />
        <x-ui::field-content>
          <x-ui::field-label for="demo-radio-vis-public">Public</x-ui::field-label>
          <x-ui::field-description>Anyone with the link can view the workspace.</x-ui::field-description>
        </x-ui::field-content>
      </x-ui::field>
    </x-ui::radio-group>
  </x-ui::field-group>
</x-ui::field-set>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reaction-on-change"
  :title="$c['examples']['reaction-on-change']['title']"
  :description="$c['examples']['reaction-on-change']['description'] ?? null"
  :note="$c['examples']['reaction-on-change']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ shipping: 'standard', changes: 0 }" x-on:ui-radio-group-change="shipping = $event.detail.value; changes++">
        <x-ui::radio-group name="demo-radio-shipping" value="standard">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="standard" id="demo-radio-ship-standard" />
            <x-ui::label for="demo-radio-ship-standard">Standard shipping (3–5 days)</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="express" id="demo-radio-ship-express" />
            <x-ui::label for="demo-radio-ship-express">Express shipping (1–2 days)</x-ui::label>
          </div>
        </x-ui::radio-group>
        <p class="text-sm text-muted-foreground">
          Selected: <span class="font-medium text-foreground" x-text="shipping">standard</span>
          · Changes: <span class="font-medium text-foreground" x-text="changes">0</span>
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ shipping: 'standard', changes: 0 }" x-on:ui-radio-group-change="shipping = $event.detail.value; changes++">
  <x-ui::radio-group name="demo-radio-shipping" value="standard">
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="standard" id="demo-radio-ship-standard" />
      <x-ui::label for="demo-radio-ship-standard">Standard shipping (3–5 days)</x-ui::label>
    </div>
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="express" id="demo-radio-ship-express" />
      <x-ui::label for="demo-radio-ship-express">Express shipping (1–2 days)</x-ui::label>
    </div>
  </x-ui::radio-group>
  <p class="text-sm text-muted-foreground">
    Selected: <span class="font-medium text-foreground" x-text="shipping">standard</span>
    · Changes: <span class="font-medium text-foreground" x-text="changes">0</span>
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="keyboard-navigation"
  :title="$c['examples']['keyboard-navigation']['title']"
  :description="$c['examples']['keyboard-navigation']['description'] ?? null"
  :note="$c['examples']['keyboard-navigation']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::radio-group name="demo-radio-keys" value="b" class="max-w-sm">
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="a" id="demo-radio-keys-a" />
          <x-ui::label for="demo-radio-keys-a">Option A</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="b" id="demo-radio-keys-b" />
          <x-ui::label for="demo-radio-keys-b">Option B</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="c" id="demo-radio-keys-c" disabled />
          <x-ui::label for="demo-radio-keys-c">Option C (disabled)</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="d" id="demo-radio-keys-d" />
          <x-ui::label for="demo-radio-keys-d">Option D</x-ui::label>
        </div>
      </x-ui::radio-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-keys" value="b" class="max-w-sm">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="a" id="demo-radio-keys-a" />
    <x-ui::label for="demo-radio-keys-a">Option A</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="b" id="demo-radio-keys-b" />
    <x-ui::label for="demo-radio-keys-b">Option B</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="c" id="demo-radio-keys-c" disabled />
    <x-ui::label for="demo-radio-keys-c">Option C (disabled)</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="d" id="demo-radio-keys-d" />
    <x-ui::label for="demo-radio-keys-d">Option D</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="form-submission"
  :title="$c['examples']['form-submission']['title']"
  :description="$c['examples']['form-submission']['description'] ?? null"
  :note="$c['examples']['form-submission']['note'] ?? null"
>
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = 'plan: ' + (new FormData($event.target).get('plan') || 'none')">
        <x-ui::radio-group name="plan" value="pro">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="free" id="demo-radio-form-free" />
            <x-ui::label for="demo-radio-form-free">Free</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="pro" id="demo-radio-form-pro" />
            <x-ui::label for="demo-radio-form-pro">Pro</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="enterprise" id="demo-radio-form-enterprise" />
            <x-ui::label for="demo-radio-form-enterprise">Enterprise</x-ui::label>
          </div>
        </x-ui::radio-group>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = 'plan: ' + (new FormData($event.target).get('plan') || 'none')">
  <x-ui::radio-group name="plan" value="pro">
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="free" id="demo-radio-form-free" />
      <x-ui::label for="demo-radio-form-free">Free</x-ui::label>
    </div>
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="pro" id="demo-radio-form-pro" />
      <x-ui::label for="demo-radio-form-pro">Pro</x-ui::label>
    </div>
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="enterprise" id="demo-radio-form-enterprise" />
      <x-ui::label for="demo-radio-form-enterprise">Enterprise</x-ui::label>
    </div>
  </x-ui::radio-group>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'radio-group',
  'title' => 'x-ui::radio-group',
  'props' => [
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['orientation', 'string', 'vertical'],
    ['class', 'string', '—'],
  ],
  'events' => [
    ['ui-radio-group-change', '{ value: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
