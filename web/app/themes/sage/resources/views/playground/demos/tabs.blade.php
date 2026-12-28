@php
$c = app(\App\Content\ContentRepository::class)->demo('tabs')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-tabs"
  :title="$c['examples']['basic-tabs']['title']"
  :description="$c['examples']['basic-tabs']['description'] ?? null"
  :note="$c['examples']['basic-tabs']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::tabs value="account" class="w-full max-w-sm">
        <x-ui::tabs-list>
          <x-ui::tabs-trigger value="account">Account</x-ui::tabs-trigger>
          <x-ui::tabs-trigger value="password">Password</x-ui::tabs-trigger>
        </x-ui::tabs-list>
        <x-ui::tabs-content value="account" class="text-muted-foreground">Make changes to your account here. Use arrow keys to switch tabs.</x-ui::tabs-content>
        <x-ui::tabs-content value="password" class="text-muted-foreground">Change your password here.</x-ui::tabs-content>
      </x-ui::tabs>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tabs value="account" class="w-full max-w-sm">
  <x-ui::tabs-list>
    <x-ui::tabs-trigger value="account">Account</x-ui::tabs-trigger>
    <x-ui::tabs-trigger value="password">Password</x-ui::tabs-trigger>
  </x-ui::tabs-list>
  <x-ui::tabs-content value="account" class="text-muted-foreground">Make changes to your account here. Use arrow keys to switch tabs.</x-ui::tabs-content>
  <x-ui::tabs-content value="password" class="text-muted-foreground">Change your password here.</x-ui::tabs-content>
</x-ui::tabs>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="line-variant"
  :title="$c['examples']['line-variant']['title']"
  :description="$c['examples']['line-variant']['description'] ?? null"
  :note="$c['examples']['line-variant']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::tabs value="overview" class="w-full max-w-sm">
        <x-ui::tabs-list variant="line">
          <x-ui::tabs-trigger value="overview">Overview</x-ui::tabs-trigger>
          <x-ui::tabs-trigger value="analytics">Analytics</x-ui::tabs-trigger>
          <x-ui::tabs-trigger value="reports">Reports</x-ui::tabs-trigger>
        </x-ui::tabs-list>
        <x-ui::tabs-content value="overview" class="text-muted-foreground">A summary of the current workspace.</x-ui::tabs-content>
        <x-ui::tabs-content value="analytics" class="text-muted-foreground">Traffic and conversion analytics.</x-ui::tabs-content>
        <x-ui::tabs-content value="reports" class="text-muted-foreground">Downloadable reports for your team.</x-ui::tabs-content>
      </x-ui::tabs>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tabs value="overview" class="w-full max-w-sm">
  <x-ui::tabs-list variant="line">
    <x-ui::tabs-trigger value="overview">Overview</x-ui::tabs-trigger>
    <x-ui::tabs-trigger value="analytics">Analytics</x-ui::tabs-trigger>
    <x-ui::tabs-trigger value="reports">Reports</x-ui::tabs-trigger>
  </x-ui::tabs-list>
  <x-ui::tabs-content value="overview" class="text-muted-foreground">A summary of the current workspace.</x-ui::tabs-content>
  <x-ui::tabs-content value="analytics" class="text-muted-foreground">Traffic and conversion analytics.</x-ui::tabs-content>
  <x-ui::tabs-content value="reports" class="text-muted-foreground">Downloadable reports for your team.</x-ui::tabs-content>
</x-ui::tabs>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="vertical-orientation"
  :title="$c['examples']['vertical-orientation']['title']"
  :description="$c['examples']['vertical-orientation']['description'] ?? null"
  :note="$c['examples']['vertical-orientation']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::tabs value="general" orientation="vertical" class="w-full max-w-md">
        <x-ui::tabs-list variant="line">
          <x-ui::tabs-trigger value="general">General</x-ui::tabs-trigger>
          <x-ui::tabs-trigger value="members">Members</x-ui::tabs-trigger>
          <x-ui::tabs-trigger value="billing">Billing</x-ui::tabs-trigger>
        </x-ui::tabs-list>
        <x-ui::tabs-content value="general" class="text-muted-foreground">Workspace name, language and timezone.</x-ui::tabs-content>
        <x-ui::tabs-content value="members" class="text-muted-foreground">Invite people and manage their roles.</x-ui::tabs-content>
        <x-ui::tabs-content value="billing" class="text-muted-foreground">Plan, invoices and payment method.</x-ui::tabs-content>
      </x-ui::tabs>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tabs value="general" orientation="vertical" class="w-full max-w-md">
  <x-ui::tabs-list variant="line">
    <x-ui::tabs-trigger value="general">General</x-ui::tabs-trigger>
    <x-ui::tabs-trigger value="members">Members</x-ui::tabs-trigger>
    <x-ui::tabs-trigger value="billing">Billing</x-ui::tabs-trigger>
  </x-ui::tabs-list>
  <x-ui::tabs-content value="general" class="text-muted-foreground">Workspace name, language and timezone.</x-ui::tabs-content>
  <x-ui::tabs-content value="members" class="text-muted-foreground">Invite people and manage their roles.</x-ui::tabs-content>
  <x-ui::tabs-content value="billing" class="text-muted-foreground">Plan, invoices and payment method.</x-ui::tabs-content>
</x-ui::tabs>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-tab-and-change-event"
  :title="$c['examples']['disabled-tab-and-change-event']['title']"
  :description="$c['examples']['disabled-tab-and-change-event']['description'] ?? null"
  :note="$c['examples']['disabled-tab-and-change-event']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-sm space-y-3" x-data="{ last: 'profile' }" x-on:ui-tabs-change="last = $event.detail.value">
        <x-ui::tabs value="profile">
          <x-ui::tabs-list>
            <x-ui::tabs-trigger value="profile">Profile</x-ui::tabs-trigger>
            <x-ui::tabs-trigger value="security" disabled>Security</x-ui::tabs-trigger>
            <x-ui::tabs-trigger value="notifications">Notifications</x-ui::tabs-trigger>
          </x-ui::tabs-list>
          <x-ui::tabs-content value="profile" class="text-muted-foreground">Public profile details.</x-ui::tabs-content>
          <x-ui::tabs-content value="security" class="text-muted-foreground">Security settings are disabled in this example.</x-ui::tabs-content>
          <x-ui::tabs-content value="notifications" class="text-muted-foreground">Choose which emails you receive.</x-ui::tabs-content>
        </x-ui::tabs>
        <p class="text-xs text-muted-foreground">Active tab: <span class="font-mono" x-text="last"></span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-sm space-y-3" x-data="{ last: 'profile' }" x-on:ui-tabs-change="last = $event.detail.value">
  <x-ui::tabs value="profile">
    <x-ui::tabs-list>
      <x-ui::tabs-trigger value="profile">Profile</x-ui::tabs-trigger>
      <x-ui::tabs-trigger value="security" disabled>Security</x-ui::tabs-trigger>
      <x-ui::tabs-trigger value="notifications">Notifications</x-ui::tabs-trigger>
    </x-ui::tabs-list>
    <x-ui::tabs-content value="profile" class="text-muted-foreground">Public profile details.</x-ui::tabs-content>
    <x-ui::tabs-content value="security" class="text-muted-foreground">Security settings are disabled in this example.</x-ui::tabs-content>
    <x-ui::tabs-content value="notifications" class="text-muted-foreground">Choose which emails you receive.</x-ui::tabs-content>
  </x-ui::tabs>
  <p class="text-xs text-muted-foreground">Active tab: <span class="font-mono" x-text="last"></span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'tabs',
  'title' => 'x-ui::tabs',
  'props' => [
    ['value', 'string|null', 'null'],
    ['orientation', 'string', 'horizontal'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-tabs-change', '{ value: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
