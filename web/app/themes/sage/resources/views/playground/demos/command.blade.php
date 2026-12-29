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

  <x-playground.example
  id="command-palette-dialog"
  :title="$c['examples']['command-palette-dialog']['title']"
  :description="$c['examples']['command-palette-dialog']['description'] ?? null"
  :note="$c['examples']['command-palette-dialog']['note'] ?? null"
  >
    <x-slot:preview>
      <div class="max-w-md" x-data="{ selected: '—' }" x-on:ui-command-select="selected = $event.detail.value" x-on:keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); $el.querySelector('[data-slot=dialog-trigger]')?.click(); }">
        <x-ui::command-dialog>
          <x-slot:trigger>Open command palette <x-ui::kbd>⌘K</x-ui::kbd></x-slot:trigger>
          <x-ui::command>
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
              </x-ui::command-group>
            </x-ui::command-list>
          </x-ui::command>
        </x-ui::command-dialog>
        <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="selected">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ selected: '—' }" x-on:ui-command-select="selected = $event.detail.value" x-on:keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); $el.querySelector('[data-slot=dialog-trigger]')?.click(); }">
  <x-ui::command-dialog>
    <x-slot:trigger>Open command palette</x-slot:trigger>
    <x-ui::command>
      <x-ui::command-input placeholder="Type a command or search..." />
      <x-ui::command-list>
        <x-ui::command-empty>No results found.</x-ui::command-empty>
        <x-ui::command-group heading="Suggestions">
          <x-ui::command-item value="calendar">Calendar</x-ui::command-item>
        </x-ui::command-group>
      </x-ui::command-list>
    </x-ui::command>
  </x-ui::command-dialog>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="command-with-keywords"
  :title="$c['examples']['command-with-keywords']['title']"
  :description="$c['examples']['command-with-keywords']['description'] ?? null"
  :note="$c['examples']['command-with-keywords']['note'] ?? null"
  >
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::command class="border border-border">
          <x-ui::command-input placeholder="Search actions..." />
          <x-ui::command-list>
            <x-ui::command-empty>No matching actions.</x-ui::command-empty>
            <x-ui::command-group heading="Actions">
              <x-ui::command-item value="copy-link" keywords="clipboard url link">Copy link</x-ui::command-item>
              <x-ui::command-item value="open-settings" keywords="preferences config">Open settings</x-ui::command-item>
              <x-ui::command-item value="invite-user" keywords="team member">Invite user</x-ui::command-item>
            </x-ui::command-group>
          </x-ui::command-list>
        </x-ui::command>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::command class="border border-border">
  <x-ui::command-input placeholder="Search actions..." />
  <x-ui::command-list>
    <x-ui::command-empty>No matching actions.</x-ui::command-empty>
    <x-ui::command-group heading="Actions">
      <x-ui::command-item value="copy-link" keywords="clipboard url link">Copy link</x-ui::command-item>
      <x-ui::command-item value="open-settings" keywords="preferences config">Open settings</x-ui::command-item>
      <x-ui::command-item value="invite-user" keywords="team member">Invite user</x-ui::command-item>
    </x-ui::command-group>
  </x-ui::command-list>
</x-ui::command>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="command-loading-state"
  :title="$c['examples']['command-loading-state']['title']"
  :description="$c['examples']['command-loading-state']['description'] ?? null"
  :note="$c['examples']['command-loading-state']['note'] ?? null"
  >
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::command class="border border-border">
          <x-ui::command-input placeholder="Search commands..." disabled />
          <x-ui::command-list>
            <x-ui::command-loading>Loading commands...</x-ui::command-loading>
          </x-ui::command-list>
        </x-ui::command>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::command class="border border-border">
  <x-ui::command-input placeholder="Search commands..." disabled />
  <x-ui::command-list>
    <x-ui::command-loading>Loading commands...</x-ui::command-loading>
  </x-ui::command-list>
</x-ui::command>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="command-in-popover"
  :title="$c['examples']['command-in-popover']['title']"
  :description="$c['examples']['command-in-popover']['description'] ?? null"
  :note="$c['examples']['command-in-popover']['note'] ?? null"
  >
    <x-slot:preview>
      <x-ui::popover>
        <x-ui::popover-trigger>Open command</x-ui::popover-trigger>
        <x-ui::popover-content class="w-80 p-0">
          <x-ui::command>
            <x-ui::command-input placeholder="Type a command or search..." autofocus />
            <x-ui::command-list>
              <x-ui::command-empty>No results found.</x-ui::command-empty>
              <x-ui::command-group heading="Actions">
                <x-ui::command-item value="copy-link">Copy link</x-ui::command-item>
                <x-ui::command-item value="open-settings">Open settings</x-ui::command-item>
              </x-ui::command-group>
            </x-ui::command-list>
          </x-ui::command>
        </x-ui::popover-content>
      </x-ui::popover>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::popover>
  <x-ui::popover-trigger>Open command</x-ui::popover-trigger>
  <x-ui::popover-content class="w-80 p-0">
    <x-ui::command>
      <x-ui::command-input placeholder="Type a command or search..." autofocus />
      <x-ui::command-list>
        <x-ui::command-empty>No results found.</x-ui::command-empty>
        <x-ui::command-group heading="Actions">
          <x-ui::command-item value="copy-link">Copy link</x-ui::command-item>
          <x-ui::command-item value="open-settings">Open settings</x-ui::command-item>
        </x-ui::command-group>
      </x-ui::command-list>
    </x-ui::command>
  </x-ui::popover-content>
</x-ui::popover>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'command',
  'title' => 'x-ui::command',
  'props' => [
    ['class', 'string', '—'],
    ['label', 'string', 'Command menu'],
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
