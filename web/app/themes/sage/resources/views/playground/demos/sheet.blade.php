@php
$c = app(\App\Content\ContentRepository::class)->demo('sheet')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-sheet"
  :title="$c['examples']['basic-sheet']['title']"
  :description="$c['examples']['basic-sheet']['description'] ?? null"
  :note="$c['examples']['basic-sheet']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::sheet>
        <x-ui::sheet-trigger>Open sheet</x-ui::sheet-trigger>
        <x-ui::sheet-content>
          <x-ui::sheet-header>
            <x-ui::sheet-title>Project settings</x-ui::sheet-title>
            <x-ui::sheet-description>Manage the project name and visibility.</x-ui::sheet-description>
          </x-ui::sheet-header>
          <div class="flex-1 space-y-4 overflow-y-auto px-4 text-sm">
            <x-ui::field>
              <x-ui::field-label for="demo-sheet-name">Name</x-ui::field-label>
              <x-ui::input id="demo-sheet-name" value="Weblegko UI" />
            </x-ui::field>
            <p class="text-muted-foreground">This panel is attached to the right edge and fills the height of the screen.</p>
          </div>
          <x-ui::sheet-footer>
            <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Close</x-ui::sheet-close>
            <x-ui::button x-on:click="hide()">Save</x-ui::button>
          </x-ui::sheet-footer>
        </x-ui::sheet-content>
      </x-ui::sheet>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sheet>
  <x-ui::sheet-trigger>Open sheet</x-ui::sheet-trigger>
  <x-ui::sheet-content>
    <x-ui::sheet-header>
      <x-ui::sheet-title>Project settings</x-ui::sheet-title>
      <x-ui::sheet-description>Manage the project name and visibility.</x-ui::sheet-description>
    </x-ui::sheet-header>
    <div class="flex-1 space-y-4 overflow-y-auto px-4 text-sm">
      <x-ui::field>
        <x-ui::field-label for="demo-sheet-name">Name</x-ui::field-label>
        <x-ui::input id="demo-sheet-name" value="Weblegko UI" />
      </x-ui::field>
      <p class="text-muted-foreground">This panel is attached to the right edge and fills the height of the screen.</p>
    </div>
    <x-ui::sheet-footer>
      <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Close</x-ui::sheet-close>
      <x-ui::button x-on:click="hide()">Save</x-ui::button>
    </x-ui::sheet-footer>
  </x-ui::sheet-content>
</x-ui::sheet>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="all-four-sides"
  :title="$c['examples']['all-four-sides']['title']"
  :description="$c['examples']['all-four-sides']['description'] ?? null"
  :note="$c['examples']['all-four-sides']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-2">
        @foreach ([['right', 'Right'], ['left', 'Left'], ['top', 'Top'], ['bottom', 'Bottom']] as [$side, $label])
          <x-ui::sheet>
            <x-ui::sheet-trigger>{{ $label }} sheet</x-ui::sheet-trigger>
            <x-ui::sheet-content :side="$side">
              <x-ui::sheet-header>
                <x-ui::sheet-title>{{ $label }} sheet</x-ui::sheet-title>
                <x-ui::sheet-description>This panel is attached to the {{ strtolower($label) }} edge.</x-ui::sheet-description>
              </x-ui::sheet-header>
              <div class="flex-1 p-4 text-sm text-muted-foreground">Content for the {{ strtolower($label) }} side.</div>
              <x-ui::sheet-footer>
                <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Close</x-ui::sheet-close>
              </x-ui::sheet-footer>
            </x-ui::sheet-content>
          </x-ui::sheet>
        @endforeach
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sheet>
  <x-ui::sheet-trigger>Right sheet</x-ui::sheet-trigger>
  <x-ui::sheet-content side="right">
    <x-ui::sheet-header>
      <x-ui::sheet-title>Right sheet</x-ui::sheet-title>
      <x-ui::sheet-description>This panel is attached to the right edge.</x-ui::sheet-description>
    </x-ui::sheet-header>
    <div class="flex-1 p-4 text-sm text-muted-foreground">Content for the right side.</div>
    <x-ui::sheet-footer>
      <x-ui::sheet-close>Close</x-ui::sheet-close>
    </x-ui::sheet-footer>
  </x-ui::sheet-content>
</x-ui::sheet>

<!-- Use side="left", side="top" or side="bottom" the same way. -->
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sheet-without-corner-close-button"
  :title="$c['examples']['sheet-without-corner-close-button']['title']"
  :description="$c['examples']['sheet-without-corner-close-button']['description'] ?? null"
  :note="$c['examples']['sheet-without-corner-close-button']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::sheet>
        <x-ui::sheet-trigger>Open form sheet</x-ui::sheet-trigger>
        <x-ui::sheet-content :show-close="false">
          <x-ui::sheet-header>
            <x-ui::sheet-title>New team member</x-ui::sheet-title>
            <x-ui::sheet-description>Invite a colleague to this workspace.</x-ui::sheet-description>
          </x-ui::sheet-header>
          <div class="flex-1 space-y-4 overflow-y-auto px-4">
            <x-ui::field>
              <x-ui::field-label for="demo-sheet-email">Email</x-ui::field-label>
              <x-ui::input id="demo-sheet-email" type="email" placeholder="name@example.com" />
            </x-ui::field>
            <x-ui::field>
              <x-ui::field-label for="demo-sheet-role">Role</x-ui::field-label>
              <x-ui::native-select id="demo-sheet-role" class="w-full">
                <x-ui::native-select-option value="member">Member</x-ui::native-select-option>
                <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
              </x-ui::native-select>
            </x-ui::field>
          </div>
          <x-ui::sheet-footer>
            <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Cancel</x-ui::sheet-close>
            <x-ui::button x-on:click="hide()">Send invite</x-ui::button>
          </x-ui::sheet-footer>
        </x-ui::sheet-content>
      </x-ui::sheet>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sheet>
  <x-ui::sheet-trigger>Open form sheet</x-ui::sheet-trigger>
  <x-ui::sheet-content :show-close="false">
    <x-ui::sheet-header>
      <x-ui::sheet-title>New team member</x-ui::sheet-title>
      <x-ui::sheet-description>Invite a colleague to this workspace.</x-ui::sheet-description>
    </x-ui::sheet-header>
    <div class="flex-1 space-y-4 overflow-y-auto px-4">
      <x-ui::field>
        <x-ui::field-label for="demo-sheet-email">Email</x-ui::field-label>
        <x-ui::input id="demo-sheet-email" type="email" placeholder="name@example.com" />
      </x-ui::field>
      <x-ui::field>
        <x-ui::field-label for="demo-sheet-role">Role</x-ui::field-label>
        <x-ui::native-select id="demo-sheet-role" class="w-full">
          <x-ui::native-select-option value="member">Member</x-ui::native-select-option>
          <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
        </x-ui::native-select>
      </x-ui::field>
    </div>
    <x-ui::sheet-footer>
      <x-ui::sheet-close>Cancel</x-ui::sheet-close>
      <x-ui::button x-on:click="hide()">Send invite</x-ui::button>
    </x-ui::sheet-footer>
  </x-ui::sheet-content>
</x-ui::sheet>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'sheet',
  'title' => 'x-ui::sheet',
  'props' => [
    ['class', 'string', '—'],
    ['open', 'bool', 'false'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
