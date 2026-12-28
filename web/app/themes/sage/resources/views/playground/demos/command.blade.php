@php
$c = app(\App\Content\ContentRepository::class)->demo('command')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-command-palette"
  :title="$c['examples']['basic-command-palette']['title']"
  :description="$c['examples']['basic-command-palette']['description'] ?? null"
  :note="$c['examples']['basic-command-palette']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-3" x-data="{ selected: '—' }" x-on:ui-command-select="selected = $event.detail.value">
        <x-ui::command class="border border-border">
          <x-ui::command-input placeholder="Type a command or search..." />
          <x-ui::command-list>
            <x-ui::command-empty>No results found.</x-ui::command-empty>
            <x-ui::command-group heading="Suggestions">
              <x-ui::command-item value="calendar"><x-ui::icon name="calendar" /> Calendar</x-ui::command-item>
              <x-ui::command-item value="notifications"><x-ui::icon name="bell" /> Notifications</x-ui::command-item>
              <x-ui::command-item value="mail"><x-ui::icon name="mail" /> Mail</x-ui::command-item>
            </x-ui::command-group>
            <x-ui::command-separator />
            <x-ui::command-group heading="Settings">
              <x-ui::command-item value="profile"><x-ui::icon name="user" /> Profile <x-ui::command-shortcut>⌘P</x-ui::command-shortcut></x-ui::command-item>
              <x-ui::command-item value="disabled-item" disabled>Disabled item</x-ui::command-item>
            </x-ui::command-group>
          </x-ui::command-list>
        </x-ui::command>
        <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="selected">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-3" x-data="{ selected: '—' }" x-on:ui-command-select="selected = $event.detail.value">
  <x-ui::command class="border border-border">
    <x-ui::command-input placeholder="Type a command or search..." />
    <x-ui::command-list>
      <x-ui::command-empty>No results found.</x-ui::command-empty>
      <x-ui::command-group heading="Suggestions">
        <x-ui::command-item value="calendar"><x-ui::icon name="calendar" /> Calendar</x-ui::command-item>
        <x-ui::command-item value="notifications"><x-ui::icon name="bell" /> Notifications</x-ui::command-item>
        <x-ui::command-item value="mail"><x-ui::icon name="mail" /> Mail</x-ui::command-item>
      </x-ui::command-group>
      <x-ui::command-separator />
      <x-ui::command-group heading="Settings">
        <x-ui::command-item value="profile"><x-ui::icon name="user" /> Profile <x-ui::command-shortcut>⌘P</x-ui::command-shortcut></x-ui::command-item>
        <x-ui::command-item value="disabled-item" disabled>Disabled item</x-ui::command-item>
      </x-ui::command-group>
    </x-ui::command-list>
  </x-ui::command>
  <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="selected">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="filter-by-value-and-custom-empty-state"
  :title="$c['examples']['filter-by-value-and-custom-empty-state']['title']"
  :description="$c['examples']['filter-by-value-and-custom-empty-state']['description'] ?? null"
  :note="$c['examples']['filter-by-value-and-custom-empty-state']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::command class="border border-border">
          <x-ui::command-input placeholder="Search actions..." />
          <x-ui::command-list>
            <x-ui::command-empty>No matching actions.</x-ui::command-empty>
            <x-ui::command-group heading="Actions">
              <x-ui::command-item value="copy-link">Copy link</x-ui::command-item>
              <x-ui::command-item value="open-settings">Open settings</x-ui::command-item>
              <x-ui::command-item value="invite-user">Invite user</x-ui::command-item>
            </x-ui::command-group>
          </x-ui::command-list>
        </x-ui::command>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md">
  <x-ui::command class="border border-border">
    <x-ui::command-input placeholder="Search actions..." />
    <x-ui::command-list>
      <x-ui::command-empty>No matching actions.</x-ui::command-empty>
      <x-ui::command-group heading="Actions">
        <x-ui::command-item value="copy-link">Copy link</x-ui::command-item>
        <x-ui::command-item value="open-settings">Open settings</x-ui::command-item>
        <x-ui::command-item value="invite-user">Invite user</x-ui::command-item>
      </x-ui::command-group>
    </x-ui::command-list>
  </x-ui::command>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'command',
  'title' => 'x-ui::command',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-command-select', '{ value: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
