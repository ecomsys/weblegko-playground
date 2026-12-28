@php
$c = app(\App\Content\ContentRepository::class)->demo('card')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-card"
  :title="$c['examples']['basic-card']['title']"
  :description="$c['examples']['basic-card']['description'] ?? null"
  :note="$c['examples']['basic-card']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::card class="w-full max-w-sm">
        <x-ui::card-header>
          <x-ui::card-title>Login to your account</x-ui::card-title>
          <x-ui::card-description>Enter your email below to login to your account.</x-ui::card-description>
          <x-ui::card-action><x-ui::button variant="link">Sign Up</x-ui::button></x-ui::card-action>
        </x-ui::card-header>
        <x-ui::card-content>
          <div class="grid gap-4">
            <div class="grid gap-2">
              <x-ui::label for="demo-card-email">Email</x-ui::label>
              <x-ui::input id="demo-card-email" type="email" placeholder="m@example.com" />
            </div>
            <div class="grid gap-2">
              <x-ui::label for="demo-card-password">Password</x-ui::label>
              <x-ui::input id="demo-card-password" type="password" />
            </div>
          </div>
        </x-ui::card-content>
        <x-ui::card-footer class="flex-col gap-2">
          <x-ui::button class="w-full">Login</x-ui::button>
          <x-ui::button variant="outline" class="w-full">Login with Google</x-ui::button>
        </x-ui::card-footer>
      </x-ui::card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card class="w-full max-w-sm">
  <x-ui::card-header>
    <x-ui::card-title>Login to your account</x-ui::card-title>
    <x-ui::card-description>Enter your email below to login to your account.</x-ui::card-description>
    <x-ui::card-action><x-ui::button variant="link">Sign Up</x-ui::button></x-ui::card-action>
  </x-ui::card-header>
  <x-ui::card-content>
    <div class="grid gap-4">
      <div class="grid gap-2">
        <x-ui::label for="demo-card-email">Email</x-ui::label>
        <x-ui::input id="demo-card-email" type="email" placeholder="m@example.com" />
      </div>
      <div class="grid gap-2">
        <x-ui::label for="demo-card-password">Password</x-ui::label>
        <x-ui::input id="demo-card-password" type="password" />
      </div>
    </div>
  </x-ui::card-content>
  <x-ui::card-footer class="flex-col gap-2">
    <x-ui::button class="w-full">Login</x-ui::button>
    <x-ui::button variant="outline" class="w-full">Login with Google</x-ui::button>
  </x-ui::card-footer>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="small-size-and-media"
  :title="$c['examples']['small-size-and-media']['title']"
  :description="$c['examples']['small-size-and-media']['description'] ?? null"
  :note="$c['examples']['small-size-and-media']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex w-full flex-wrap gap-4">
        <x-ui::card size="sm" class="w-full max-w-xs">
          <x-ui::card-header>
            <x-ui::card-title>Small card</x-ui::card-title>
            <x-ui::card-description>Compact spacing variant.</x-ui::card-description>
          </x-ui::card-header>
          <x-ui::card-content class="text-muted-foreground">Card content goes here.</x-ui::card-content>
        </x-ui::card>

        <x-ui::card class="w-full max-w-xs">
          <div class="flex h-28 items-center justify-center bg-gradient-to-br from-muted to-muted/40 text-xs text-muted-foreground" role="img" aria-label="Cover preview">Cover image</div>
          <x-ui::card-header>
            <x-ui::card-title>Project Aurora</x-ui::card-title>
            <x-ui::card-description>Updated 2 hours ago</x-ui::card-description>
          </x-ui::card-header>
          <x-ui::card-footer class="justify-between gap-2">
            <span class="text-xs text-muted-foreground">3 members</span>
            <x-ui::button size="sm" variant="outline">Open</x-ui::button>
          </x-ui::card-footer>
        </x-ui::card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex w-full flex-wrap gap-4">
  <x-ui::card size="sm" class="w-full max-w-xs">
    <x-ui::card-header>
      <x-ui::card-title>Small card</x-ui::card-title>
      <x-ui::card-description>Compact spacing variant.</x-ui::card-description>
    </x-ui::card-header>
    <x-ui::card-content class="text-muted-foreground">Card content goes here.</x-ui::card-content>
  </x-ui::card>

  <x-ui::card class="w-full max-w-xs">
    <div class="flex h-28 items-center justify-center bg-gradient-to-br from-muted to-muted/40 text-xs text-muted-foreground" role="img" aria-label="Cover preview">Cover image</div>
    <x-ui::card-header>
      <x-ui::card-title>Project Aurora</x-ui::card-title>
      <x-ui::card-description>Updated 2 hours ago</x-ui::card-description>
    </x-ui::card-header>
    <x-ui::card-footer class="justify-between gap-2">
      <span class="text-xs text-muted-foreground">3 members</span>
      <x-ui::button size="sm" variant="outline">Open</x-ui::button>
    </x-ui::card-footer>
  </x-ui::card>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="card-with-border-header-and-action-footer"
  :title="$c['examples']['card-with-border-header-and-action-footer']['title']"
  :description="$c['examples']['card-with-border-header-and-action-footer']['description'] ?? null"
  :note="$c['examples']['card-with-border-header-and-action-footer']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::card class="w-full max-w-md">
        <x-ui::card-header class="border-b">
          <x-ui::card-title>Notifications</x-ui::card-title>
          <x-ui::card-description>Choose when we should send you email.</x-ui::card-description>
          <x-ui::card-action><x-ui::badge>Beta</x-ui::badge></x-ui::card-action>
        </x-ui::card-header>
        <x-ui::card-content class="grid gap-3 text-sm">
          <div class="flex items-center justify-between gap-3">
            <span>Product updates</span>
            <x-ui::switch checked aria-label="Product updates" />
          </div>
          <div class="flex items-center justify-between gap-3">
            <span>Weekly digest</span>
            <x-ui::switch aria-label="Weekly digest" />
          </div>
        </x-ui::card-content>
        <x-ui::card-footer class="justify-between gap-2">
          <x-ui::button variant="ghost" size="sm">Cancel</x-ui::button>
          <x-ui::button size="sm">Save</x-ui::button>
        </x-ui::card-footer>
      </x-ui::card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card class="w-full max-w-md">
  <x-ui::card-header class="border-b">
    <x-ui::card-title>Notifications</x-ui::card-title>
    <x-ui::card-description>Choose when we should send you email.</x-ui::card-description>
    <x-ui::card-action><x-ui::badge>Beta</x-ui::badge></x-ui::card-action>
  </x-ui::card-header>
  <x-ui::card-content class="grid gap-3 text-sm">
    <div class="flex items-center justify-between gap-3">
      <span>Product updates</span>
      <x-ui::switch checked aria-label="Product updates" />
    </div>
    <div class="flex items-center justify-between gap-3">
      <span>Weekly digest</span>
      <x-ui::switch aria-label="Weekly digest" />
    </div>
  </x-ui::card-content>
  <x-ui::card-footer class="justify-between gap-2">
    <x-ui::button variant="ghost" size="sm">Cancel</x-ui::button>
    <x-ui::button size="sm">Save</x-ui::button>
  </x-ui::card-footer>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'card',
  'title' => 'x-ui::card',
  'props' => [
    ['size', 'string', 'default'],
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
