@php
$c = app(\App\Content\ContentRepository::class)->demo('menubar')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="application-menubar"
  :title="$c['examples']['application-menubar']['title']"
  :description="$c['examples']['application-menubar']['description'] ?? null"
  :note="$c['examples']['application-menubar']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value + ($event.detail.checked !== undefined ? ' (' + ($event.detail.checked ? 'checked' : 'unchecked') + ')' : '')">
        <x-ui::menubar>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-48">
              <x-ui::menubar-label>File</x-ui::menubar-label>
              <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
              <x-ui::menubar-item value="new-window">New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
              <x-ui::menubar-separator />
              <x-ui::menubar-sub>
                <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
                <x-ui::menubar-sub-content>
                  <x-ui::menubar-item value="email-link">Email link</x-ui::menubar-item>
                  <x-ui::menubar-item value="messages">Messages</x-ui::menubar-item>
                  <x-ui::menubar-separator />
                  <x-ui::menubar-item value="delete-share" variant="destructive">Delete</x-ui::menubar-item>
                </x-ui::menubar-sub-content>
              </x-ui::menubar-sub>
              <x-ui::menubar-separator />
              <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-52">
              <x-ui::menubar-checkbox-item :checked="true">Show Bookmarks</x-ui::menubar-checkbox-item>
              <x-ui::menubar-checkbox-item>Show Full URLs</x-ui::menubar-checkbox-item>
              <x-ui::menubar-separator />
              <x-ui::menubar-radio-group value="pedro">
                <x-ui::menubar-label :inset="true">People</x-ui::menubar-label>
                <x-ui::menubar-radio-item value="pedro">Pedro Duarte</x-ui::menubar-radio-item>
                <x-ui::menubar-radio-item value="colm">Colm Tuite</x-ui::menubar-radio-item>
              </x-ui::menubar-radio-group>
              <x-ui::menubar-separator />
              <x-ui::menubar-item disabled inset>Disabled item</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
        </x-ui::menubar>
        <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value + ($event.detail.checked !== undefined ? ' (' + ($event.detail.checked ? 'checked' : 'unchecked') + ')' : '')">
  <x-ui::menubar>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-48">
        <x-ui::menubar-label>File</x-ui::menubar-label>
        <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
        <x-ui::menubar-item value="new-window">New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
        <x-ui::menubar-separator />
        <x-ui::menubar-sub>
          <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
          <x-ui::menubar-sub-content>
            <x-ui::menubar-item value="email-link">Email link</x-ui::menubar-item>
            <x-ui::menubar-item value="messages">Messages</x-ui::menubar-item>
            <x-ui::menubar-separator />
            <x-ui::menubar-item value="delete-share" variant="destructive">Delete</x-ui::menubar-item>
          </x-ui::menubar-sub-content>
        </x-ui::menubar-sub>
        <x-ui::menubar-separator />
        <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-52">
        <x-ui::menubar-checkbox-item :checked="true">Show Bookmarks</x-ui::menubar-checkbox-item>
        <x-ui::menubar-checkbox-item>Show Full URLs</x-ui::menubar-checkbox-item>
        <x-ui::menubar-separator />
        <x-ui::menubar-radio-group value="pedro">
          <x-ui::menubar-label :inset="true">People</x-ui::menubar-label>
          <x-ui::menubar-radio-item value="pedro">Pedro Duarte</x-ui::menubar-radio-item>
          <x-ui::menubar-radio-item value="colm">Colm Tuite</x-ui::menubar-radio-item>
        </x-ui::menubar-radio-group>
        <x-ui::menubar-separator />
        <x-ui::menubar-item disabled inset>Disabled item</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
  </x-ui::menubar>
  <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="submenus-and-pointer-transitions"
  :title="$c['examples']['submenus-and-pointer-transitions']['title']"
  :description="$c['examples']['submenus-and-pointer-transitions']['description'] ?? null"
  :note="$c['examples']['submenus-and-pointer-transitions']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value">
        <x-ui::menubar>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-44">
              <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
              <x-ui::menubar-separator />
              <x-ui::menubar-sub>
                <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
                <x-ui::menubar-sub-content class="w-36">
                  <x-ui::menubar-item value="share-email">Email link</x-ui::menubar-item>
                  <x-ui::menubar-item value="share-message">Message</x-ui::menubar-item>
                  <x-ui::menubar-item value="share-chat">Chat</x-ui::menubar-item>
                </x-ui::menubar-sub-content>
              </x-ui::menubar-sub>
              <x-ui::menubar-sub>
                <x-ui::menubar-sub-trigger>Export</x-ui::menubar-sub-trigger>
                <x-ui::menubar-sub-content class="w-36">
                  <x-ui::menubar-item value="export-pdf">PDF</x-ui::menubar-item>
                  <x-ui::menubar-item value="export-html">HTML</x-ui::menubar-item>
                  <x-ui::menubar-item value="export-zip">ZIP archive</x-ui::menubar-item>
                </x-ui::menubar-sub-content>
              </x-ui::menubar-sub>
              <x-ui::menubar-separator />
              <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
          <x-ui::menubar-menu>
            <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
            <x-ui::menubar-content class="w-44">
              <x-ui::menubar-item value="reload">Reload</x-ui::menubar-item>
              <x-ui::menubar-item value="zoom-in">Zoom In</x-ui::menubar-item>
              <x-ui::menubar-item value="zoom-out">Zoom Out</x-ui::menubar-item>
            </x-ui::menubar-content>
          </x-ui::menubar-menu>
        </x-ui::menubar>
        <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4" x-data="{ last: '—' }" x-on:ui-menubar-select="last = $event.detail.value">
  <x-ui::menubar>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-44">
        <x-ui::menubar-item value="new-tab">New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
        <x-ui::menubar-separator />
        <x-ui::menubar-sub>
          <x-ui::menubar-sub-trigger>Share</x-ui::menubar-sub-trigger>
          <x-ui::menubar-sub-content class="w-36">
            <x-ui::menubar-item value="share-email">Email link</x-ui::menubar-item>
            <x-ui::menubar-item value="share-message">Message</x-ui::menubar-item>
            <x-ui::menubar-item value="share-chat">Chat</x-ui::menubar-item>
          </x-ui::menubar-sub-content>
        </x-ui::menubar-sub>
        <x-ui::menubar-sub>
          <x-ui::menubar-sub-trigger>Export</x-ui::menubar-sub-trigger>
          <x-ui::menubar-sub-content class="w-36">
            <x-ui::menubar-item value="export-pdf">PDF</x-ui::menubar-item>
            <x-ui::menubar-item value="export-html">HTML</x-ui::menubar-item>
            <x-ui::menubar-item value="export-zip">ZIP archive</x-ui::menubar-item>
          </x-ui::menubar-sub-content>
        </x-ui::menubar-sub>
        <x-ui::menubar-separator />
        <x-ui::menubar-item value="close" variant="destructive">Close</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
    <x-ui::menubar-menu>
      <x-ui::menubar-trigger>View</x-ui::menubar-trigger>
      <x-ui::menubar-content class="w-44">
        <x-ui::menubar-item value="reload">Reload</x-ui::menubar-item>
        <x-ui::menubar-item value="zoom-in">Zoom In</x-ui::menubar-item>
        <x-ui::menubar-item value="zoom-out">Zoom Out</x-ui::menubar-item>
      </x-ui::menubar-content>
    </x-ui::menubar-menu>
  </x-ui::menubar>
  <p class="text-sm text-muted-foreground">Last selected: <span class="font-medium text-foreground" x-text="last">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="align-end"
  :title="$c['examples']['align-end']['title']"
  :description="$c['examples']['align-end']['description'] ?? null"
  :note="$c['examples']['align-end']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::menubar class="w-full justify-between">
        <x-ui::menubar-menu>
          <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
          <x-ui::menubar-content class="w-48">
            <x-ui::menubar-item>New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
            <x-ui::menubar-item>New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
          </x-ui::menubar-content>
        </x-ui::menubar-menu>
        <x-ui::menubar-menu>
          <x-ui::menubar-trigger>Edit</x-ui::menubar-trigger>
          <x-ui::menubar-content align="end" class="w-44">
            <x-ui::menubar-item>Undo <x-ui::menubar-shortcut>⌘Z</x-ui::menubar-shortcut></x-ui::menubar-item>
            <x-ui::menubar-item disabled>Redo</x-ui::menubar-item>
          </x-ui::menubar-content>
        </x-ui::menubar-menu>
      </x-ui::menubar>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::menubar class="w-full justify-between">
  <x-ui::menubar-menu>
    <x-ui::menubar-trigger>File</x-ui::menubar-trigger>
    <x-ui::menubar-content class="w-48">
      <x-ui::menubar-item>New Tab <x-ui::menubar-shortcut>⌘T</x-ui::menubar-shortcut></x-ui::menubar-item>
      <x-ui::menubar-item>New Window <x-ui::menubar-shortcut>⌘N</x-ui::menubar-shortcut></x-ui::menubar-item>
    </x-ui::menubar-content>
  </x-ui::menubar-menu>
  <x-ui::menubar-menu>
    <x-ui::menubar-trigger>Edit</x-ui::menubar-trigger>
    <x-ui::menubar-content align="end" class="w-44">
      <x-ui::menubar-item>Undo <x-ui::menubar-shortcut>⌘Z</x-ui::menubar-shortcut></x-ui::menubar-item>
      <x-ui::menubar-item disabled>Redo</x-ui::menubar-item>
    </x-ui::menubar-content>
  </x-ui::menubar-menu>
</x-ui::menubar>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'menubar',
  'title' => 'x-ui::menubar',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-menubar-select', '{ value: string, checked?: boolean }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
