<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Tabs switch between related views in one place without leaving the page. Use them for settings groups, account sections or detail panels when the content is related and users compare a few views. Tabs List holds the triggers, and each Tabs Content is shown only while its trigger is active. The active view is also emitted as a ui-tabs-change event.
  </p>

  <x-playground.example
    title="Basic tabs"
    description="Put Tabs List and Tabs Content elements inside Tabs. Every Tabs Trigger and Tabs Content needs the same value. The value prop on Tabs selects the initial tab; the first trigger is used when value is omitted."
    note="Tabs List has role=&quot;tablist&quot;, triggers have role=&quot;tab&quot;, aria-selected and roving tabindex, and content panels have role=&quot;tabpanel&quot;. The default variant uses a muted background for the list.">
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
    title="Line variant"
    description="Set variant=&quot;line&quot; on Tabs List for an underline style with a transparent background. The active trigger gets a bottom line in horizontal orientation (or a right line in vertical orientation)."
    note="Variant is set on Tabs List, not on Tabs. It accepts default and line.">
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
    title="Vertical orientation"
    description="Set orientation=&quot;vertical&quot; on Tabs to place the list on the left and the content on the right. The list becomes a vertical column and the active line, if you use the line variant, is drawn on the right edge of the trigger."
    note="In vertical orientation ArrowUp and ArrowDown move between triggers; in horizontal orientation ArrowLeft and ArrowRight do. Home and End work in both orientations.">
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
    title="Disabled tab and change event"
    description="Add disabled to a Tabs Trigger to make it unavailable. Listen to ui-tabs-change on an ancestor to react to the selected tab; the event detail contains the selected value."
    note="Disabled triggers are skipped by the arrow keys and cannot be focused. Content keeps its DOM state while hidden with x-show, so form values survive switching tabs.">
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
    'title' => 'x-ui::tabs',
    'description' => 'groups tab triggers and their content panels.',
    'props' => [
      ['value', 'string|null', 'null', 'Value of the tab that is active on first render. When omitted, the first enabled trigger is selected.'],
      ['orientation', 'string', "horizontal", "horizontal or vertical. Changes layout and which arrow keys switch tabs."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [
      ['ui-tabs-change', '{ value: string }', 'Fires from the Tabs root when a tab is selected by click or keyboard.'],
    ],
    'slots' => [
      ['default', 'Tabs List and Tabs Content elements.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::tabs-list</code> — tab list with <code>role=&quot;tablist&quot;</code>; prop <code>variant</code>: <code>default</code> (muted background) or <code>line</code> (underline, transparent background). Accepts <code>class</code> and attributes.</li>
        <li><code>x-ui::tabs-trigger</code> — tab button; required prop <code>value</code>, optional <code>disabled</code>. Gets <code>role=&quot;tab&quot;</code>, <code>aria-selected</code>, <code>data-state=&quot;active|inactive&quot;</code> and roving <code>tabindex</code> (0 for the active tab, -1 for others).</li>
        <li><code>x-ui::tabs-content</code> — panel with <code>role=&quot;tabpanel&quot;</code>; required prop <code>value</code>. Shown with <code>x-show</code> when its value equals the active tab; hidden panels stay in the DOM.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: focus the active trigger, then ArrowLeft/ArrowRight (or ArrowUp/ArrowDown in vertical orientation) switch tabs, Home and End jump to the first and last enabled trigger, and disabled triggers are skipped. The active tab receives focus and selection follows focus. Tabs is not a full ARIA tabpanel wiring with <code>aria-controls</code>; connect panels to triggers with your own ids if your content needs that. State is internal after first render: <code>value</code> sets the initial tab only, and there is no external setter or two-way binding. Use <code>ui-tabs-change</code> to observe changes.</p>',
  ])
</div>
