@php
$c = app(\App\Content\ContentRepository::class)->demo('dropdown-menu')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-dropdown-menu"
  :title="$c['examples']['basic-dropdown-menu']['title']"
  :description="$c['examples']['basic-dropdown-menu']['description'] ?? null"
  :note="$c['examples']['basic-dropdown-menu']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::dropdown-menu>
        <x-ui::dropdown-menu-trigger>Open menu</x-ui::dropdown-menu-trigger>
        <x-ui::dropdown-menu-content class="w-48">
          <x-ui::dropdown-menu-label>My Account</x-ui::dropdown-menu-label>
          <x-ui::dropdown-menu-separator />
          <x-ui::dropdown-menu-item>Profile <x-ui::dropdown-menu-shortcut>⌘P</x-ui::dropdown-menu-shortcut></x-ui::dropdown-menu-item>
          <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
          <x-ui::dropdown-menu-item disabled>Disabled item</x-ui::dropdown-menu-item>
          <x-ui::dropdown-menu-separator />
          <x-ui::dropdown-menu-item variant="destructive">Log out</x-ui::dropdown-menu-item>
        </x-ui::dropdown-menu-content>
      </x-ui::dropdown-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dropdown-menu>
  <x-ui::dropdown-menu-trigger>Open menu</x-ui::dropdown-menu-trigger>
  <x-ui::dropdown-menu-content class="w-48">
    <x-ui::dropdown-menu-label>My Account</x-ui::dropdown-menu-label>
    <x-ui::dropdown-menu-separator />
    <x-ui::dropdown-menu-item>Profile <x-ui::dropdown-menu-shortcut>⌘P</x-ui::dropdown-menu-shortcut></x-ui::dropdown-menu-item>
    <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
    <x-ui::dropdown-menu-item disabled>Disabled item</x-ui::dropdown-menu-item>
    <x-ui::dropdown-menu-separator />
    <x-ui::dropdown-menu-item variant="destructive">Log out</x-ui::dropdown-menu-item>
  </x-ui::dropdown-menu-content>
</x-ui::dropdown-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="groups-icons-and-inset"
  :title="$c['examples']['groups-icons-and-inset']['title']"
  :description="$c['examples']['groups-icons-and-inset']['description'] ?? null"
  :note="$c['examples']['groups-icons-and-inset']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::dropdown-menu>
        <x-ui::dropdown-menu-trigger>Open grouped menu</x-ui::dropdown-menu-trigger>
        <x-ui::dropdown-menu-content class="w-52">
          <x-ui::dropdown-menu-group>
            <x-ui::dropdown-menu-label inset>My Account</x-ui::dropdown-menu-label>
            <x-ui::dropdown-menu-item><x-ui::icon name="user" /> Profile</x-ui::dropdown-menu-item>
            <x-ui::dropdown-menu-item><x-ui::icon name="mail" /> Messages</x-ui::dropdown-menu-item>
          </x-ui::dropdown-menu-group>
          <x-ui::dropdown-menu-separator />
          <x-ui::dropdown-menu-group>
            <x-ui::dropdown-menu-label inset>Workspace</x-ui::dropdown-menu-label>
            <x-ui::dropdown-menu-item><x-ui::icon name="bell" /> Notifications</x-ui::dropdown-menu-item>
            <x-ui::dropdown-menu-item disabled><x-ui::icon name="box" /> Archived</x-ui::dropdown-menu-item>
          </x-ui::dropdown-menu-group>
        </x-ui::dropdown-menu-content>
      </x-ui::dropdown-menu>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dropdown-menu>
  <x-ui::dropdown-menu-trigger>Open grouped menu</x-ui::dropdown-menu-trigger>
  <x-ui::dropdown-menu-content class="w-52">
    <x-ui::dropdown-menu-group>
      <x-ui::dropdown-menu-label inset>My Account</x-ui::dropdown-menu-label>
      <x-ui::dropdown-menu-item><x-ui::icon name="user" /> Profile</x-ui::dropdown-menu-item>
      <x-ui::dropdown-menu-item><x-ui::icon name="mail" /> Messages</x-ui::dropdown-menu-item>
    </x-ui::dropdown-menu-group>
    <x-ui::dropdown-menu-separator />
    <x-ui::dropdown-menu-group>
      <x-ui::dropdown-menu-label inset>Workspace</x-ui::dropdown-menu-label>
      <x-ui::dropdown-menu-item><x-ui::icon name="bell" /> Notifications</x-ui::dropdown-menu-item>
      <x-ui::dropdown-menu-item disabled><x-ui::icon name="box" /> Archived</x-ui::dropdown-menu-item>
    </x-ui::dropdown-menu-group>
  </x-ui::dropdown-menu-content>
</x-ui::dropdown-menu>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="alignment-and-side"
  :title="$c['examples']['alignment-and-side']['title']"
  :description="$c['examples']['alignment-and-side']['description'] ?? null"
  :note="$c['examples']['alignment-and-side']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex justify-end">
          <x-ui::dropdown-menu>
            <x-ui::dropdown-menu-trigger>Align end</x-ui::dropdown-menu-trigger>
            <x-ui::dropdown-menu-content align="end" class="w-48">
              <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
            </x-ui::dropdown-menu-content>
          </x-ui::dropdown-menu>
        </div>
        <div class="pt-36">
          <x-ui::dropdown-menu>
            <x-ui::dropdown-menu-trigger>Open above</x-ui::dropdown-menu-trigger>
            <x-ui::dropdown-menu-content side="top" class="w-48">
              <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
              <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
            </x-ui::dropdown-menu-content>
          </x-ui::dropdown-menu>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <div class="flex justify-end">
    <x-ui::dropdown-menu>
      <x-ui::dropdown-menu-trigger>Align end</x-ui::dropdown-menu-trigger>
      <x-ui::dropdown-menu-content align="end" class="w-48">
        <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
      </x-ui::dropdown-menu-content>
    </x-ui::dropdown-menu>
  </div>
  <div class="pt-36">
    <x-ui::dropdown-menu>
      <x-ui::dropdown-menu-trigger>Open above</x-ui::dropdown-menu-trigger>
      <x-ui::dropdown-menu-content side="top" class="w-48">
        <x-ui::dropdown-menu-item>Profile</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Billing</x-ui::dropdown-menu-item>
        <x-ui::dropdown-menu-item>Settings</x-ui::dropdown-menu-item>
      </x-ui::dropdown-menu-content>
    </x-ui::dropdown-menu>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'dropdown-menu',
  'title' => 'x-ui::dropdown-menu',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
