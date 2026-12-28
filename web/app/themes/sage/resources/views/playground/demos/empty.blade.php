@php
$c = app(\App\Content\ContentRepository::class)->demo('empty')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="empty-state-with-icon"
  :title="$c['examples']['empty-state-with-icon']['title']"
  :description="$c['examples']['empty-state-with-icon']['description'] ?? null"
  :note="$c['examples']['empty-state-with-icon']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::empty class="border">
        <x-ui::empty-header>
          <x-ui::empty-media variant="icon">
            <x-ui::icon name="box" />
          </x-ui::empty-media>
          <x-ui::empty-title>No projects yet</x-ui::empty-title>
          <x-ui::empty-description>You have not created any projects yet. Start by creating your first project.</x-ui::empty-description>
        </x-ui::empty-header>
        <x-ui::empty-content>
          <x-ui::button size="sm">Create project</x-ui::button>
        </x-ui::empty-content>
      </x-ui::empty>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::empty class="border">
  <x-ui::empty-header>
    <x-ui::empty-media variant="icon">
      <x-ui::icon name="box" />
    </x-ui::empty-media>
    <x-ui::empty-title>No projects yet</x-ui::empty-title>
    <x-ui::empty-description>You have not created any projects yet. Start by creating your first project.</x-ui::empty-description>
  </x-ui::empty-header>
  <x-ui::empty-content>
    <x-ui::button size="sm">Create project</x-ui::button>
  </x-ui::empty-content>
</x-ui::empty>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="search-results-with-secondary-actions"
  :title="$c['examples']['search-results-with-secondary-actions']['title']"
  :description="$c['examples']['search-results-with-secondary-actions']['description'] ?? null"
  :note="$c['examples']['search-results-with-secondary-actions']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::empty class="rounded-xl bg-muted/40">
        <x-ui::empty-header>
          <x-ui::empty-media>
            <x-ui::icon name="search" class="size-6 text-muted-foreground" />
          </x-ui::empty-media>
          <x-ui::empty-title>No results found</x-ui::empty-title>
          <x-ui::empty-description>Try a different search term or clear the filters.</x-ui::empty-description>
        </x-ui::empty-header>
        <x-ui::empty-content>
          <div class="flex gap-2">
            <x-ui::button variant="outline" size="sm">Clear filters</x-ui::button>
            <x-ui::button variant="ghost" size="sm">Learn more</x-ui::button>
          </div>
        </x-ui::empty-content>
      </x-ui::empty>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::empty class="rounded-xl bg-muted/40">
  <x-ui::empty-header>
    <x-ui::empty-media>
      <x-ui::icon name="search" class="size-6 text-muted-foreground" />
    </x-ui::empty-media>
    <x-ui::empty-title>No results found</x-ui::empty-title>
    <x-ui::empty-description>Try a different search term or clear the filters.</x-ui::empty-description>
  </x-ui::empty-header>
  <x-ui::empty-content>
    <div class="flex gap-2">
      <x-ui::button variant="outline" size="sm">Clear filters</x-ui::button>
      <x-ui::button variant="ghost" size="sm">Learn more</x-ui::button>
    </div>
  </x-ui::empty-content>
</x-ui::empty>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="compact-empty-state-inside-a-card"
  :title="$c['examples']['compact-empty-state-inside-a-card']['title']"
  :description="$c['examples']['compact-empty-state-inside-a-card']['description'] ?? null"
  :note="$c['examples']['compact-empty-state-inside-a-card']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::card class="w-full max-w-sm">
        <x-ui::card-header class="border-b">
          <x-ui::card-title>Team members</x-ui::card-title>
          <x-ui::card-description>People with access to this workspace.</x-ui::card-description>
        </x-ui::card-header>
        <x-ui::empty class="p-6">
          <x-ui::empty-header>
            <x-ui::empty-media variant="icon">
              <x-ui::icon name="user" />
            </x-ui::empty-media>
            <x-ui::empty-title>No members invited</x-ui::empty-title>
            <x-ui::empty-description>Invite a teammate to collaborate on this project.</x-ui::empty-description>
          </x-ui::empty-header>
          <x-ui::empty-content>
            <x-ui::button size="sm">Invite member</x-ui::button>
          </x-ui::empty-content>
        </x-ui::empty>
      </x-ui::card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card class="w-full max-w-sm">
  <x-ui::card-header class="border-b">
    <x-ui::card-title>Team members</x-ui::card-title>
    <x-ui::card-description>People with access to this workspace.</x-ui::card-description>
  </x-ui::card-header>
  <x-ui::empty class="p-6">
    <x-ui::empty-header>
      <x-ui::empty-media variant="icon">
        <x-ui::icon name="user" />
      </x-ui::empty-media>
      <x-ui::empty-title>No members invited</x-ui::empty-title>
      <x-ui::empty-description>Invite a teammate to collaborate on this project.</x-ui::empty-description>
    </x-ui::empty-header>
    <x-ui::empty-content>
      <x-ui::button size="sm">Invite member</x-ui::button>
    </x-ui::empty-content>
  </x-ui::empty>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'empty',
  'title' => 'x-ui::empty',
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
