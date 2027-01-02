@php
$c = app(\App\Content\ContentRepository::class)->demo('timeline');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="order-history" :title="$c['examples']['order-history']['title']" :description="$c['examples']['order-history']['description'] ?? null" :note="$c['examples']['order-history']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::timeline :items="[
          ['date' => '2027-01-10 09:12', 'title' => 'Order placed', 'description' => 'Your order #1042 was received.', 'status' => 'success', 'icon' => 'shopping-cart'],
          ['date' => '2027-01-10 09:15', 'title' => 'Payment confirmed', 'description' => 'Card payment was approved.', 'status' => 'success', 'icon' => 'credit-card'],
          ['date' => '2027-01-10 11:30', 'title' => 'Packed', 'description' => 'Items were picked and packed.', 'status' => 'success', 'icon' => 'package'],
          ['date' => '2027-01-11 08:00', 'title' => 'Shipped', 'description' => 'Handed to the courier.', 'status' => 'warning', 'icon' => 'truck'],
          ['date' => '2027-01-13 14:20', 'title' => 'Delivered', 'description' => 'Delivered to the front desk.', 'status' => 'muted', 'icon' => 'home'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline :items="[
  ['date' => '2027-01-10 09:12', 'title' => 'Order placed', 'description' => 'Your order #1042 was received.', 'status' => 'success', 'icon' => 'shopping-cart'],
  ['date' => '2027-01-10 09:15', 'title' => 'Payment confirmed', 'description' => 'Card payment was approved.', 'status' => 'success', 'icon' => 'credit-card'],
  ['date' => '2027-01-10 11:30', 'title' => 'Packed', 'description' => 'Items were picked and packed.', 'status' => 'success', 'icon' => 'package'],
  ['date' => '2027-01-11 08:00', 'title' => 'Shipped', 'description' => 'Handed to the courier.', 'status' => 'warning', 'icon' => 'truck'],
  ['date' => '2027-01-13 14:20', 'title' => 'Delivered', 'description' => 'Delivered to the front desk.', 'status' => 'muted', 'icon' => 'home'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="project-history" :title="$c['examples']['project-history']['title']" :description="$c['examples']['project-history']['description'] ?? null" :note="$c['examples']['project-history']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::timeline :items="[
          ['date' => '2026-11-03', 'title' => 'Discovery', 'description' => 'Requirements and scope were agreed with the client.', 'status' => 'success'],
          ['date' => '2026-11-20', 'title' => 'Design', 'description' => 'Wireframes and visual design were approved.', 'status' => 'success'],
          ['date' => '2026-12-15', 'title' => 'Development', 'description' => 'Core features were implemented and reviewed.', 'status' => 'success'],
          ['date' => '2027-01-05', 'title' => 'Testing', 'description' => 'Regression and accessibility checks are running.', 'status' => 'warning'],
          ['date' => '2027-01-20', 'title' => 'Release', 'description' => 'Production deployment is planned.', 'status' => 'muted'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline :items="[
  ['date' => '2026-11-03', 'title' => 'Discovery', 'description' => 'Requirements and scope were agreed with the client.', 'status' => 'success'],
  ['date' => '2026-11-20', 'title' => 'Design', 'description' => 'Wireframes and visual design were approved.', 'status' => 'success'],
  ['date' => '2026-12-15', 'title' => 'Development', 'description' => 'Core features were implemented and reviewed.', 'status' => 'success'],
  ['date' => '2027-01-05', 'title' => 'Testing', 'description' => 'Regression and accessibility checks are running.', 'status' => 'warning'],
  ['date' => '2027-01-20', 'title' => 'Release', 'description' => 'Production deployment is planned.', 'status' => 'muted'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="chronology" :title="$c['examples']['chronology']['title']" :description="$c['examples']['chronology']['description'] ?? null" :note="$c['examples']['chronology']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::timeline :items="[
          ['date' => '2027-01-12 08:30', 'title' => 'Login from new device', 'description' => 'A new browser session was created in Berlin.'],
          ['date' => '2027-01-12 09:05', 'title' => 'Profile updated', 'description' => 'Display name and avatar were changed.'],
          ['date' => '2027-01-12 09:40', 'title' => 'Password changed', 'description' => 'The account password was updated.', 'status' => 'warning'],
          ['date' => '2027-01-12 10:15', 'title' => 'Two-factor enabled', 'description' => 'Authenticator app was connected.', 'status' => 'success'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline :items="[
  ['date' => '2027-01-12 08:30', 'title' => 'Login from new device', 'description' => 'A new browser session was created in Berlin.'],
  ['date' => '2027-01-12 09:05', 'title' => 'Profile updated', 'description' => 'Display name and avatar were changed.'],
  ['date' => '2027-01-12 09:40', 'title' => 'Password changed', 'description' => 'The account password was updated.', 'status' => 'warning'],
  ['date' => '2027-01-12 10:15', 'title' => 'Two-factor enabled', 'description' => 'Authenticator app was connected.', 'status' => 'success'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="horizontal" :title="$c['examples']['horizontal']['title']" :description="$c['examples']['horizontal']['description'] ?? null" :note="$c['examples']['horizontal']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-full">
        <x-ui::timeline orientation="horizontal" :items="[
          ['date' => 'Q1', 'title' => 'Plan', 'description' => 'Define scope.'],
          ['date' => 'Q2', 'title' => 'Build', 'description' => 'Implement features.', 'status' => 'success'],
          ['date' => 'Q3', 'title' => 'Test', 'description' => 'QA and fixes.', 'status' => 'warning'],
          ['date' => 'Q4', 'title' => 'Launch', 'description' => 'Release to users.', 'status' => 'muted'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline orientation="horizontal" :items="[
  ['date' => 'Q1', 'title' => 'Plan', 'description' => 'Define scope.'],
  ['date' => 'Q2', 'title' => 'Build', 'description' => 'Implement features.', 'status' => 'success'],
  ['date' => 'Q3', 'title' => 'Test', 'description' => 'QA and fixes.', 'status' => 'warning'],
  ['date' => 'Q4', 'title' => 'Launch', 'description' => 'Release to users.', 'status' => 'muted'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="compact" :title="$c['examples']['compact']['title']" :description="$c['examples']['compact']['description'] ?? null" :note="$c['examples']['compact']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::timeline size="sm" :items="[
          ['title' => 'Signed in'],
          ['title' => 'Viewed dashboard'],
          ['title' => 'Exported report'],
          ['title' => 'Signed out'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline size="sm" :items="[
  ['title' => 'Signed in'],
  ['title' => 'Viewed dashboard'],
  ['title' => 'Exported report'],
  ['title' => 'Signed out'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="markers" :title="$c['examples']['markers']['title']" :description="$c['examples']['markers']['description'] ?? null" :note="$c['examples']['markers']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::timeline :items="[
          ['title' => 'Default marker', 'description' => 'Uses the primary colour.'],
          ['title' => 'Success', 'description' => 'Completed step.', 'status' => 'success', 'icon' => 'check'],
          ['title' => 'Warning', 'description' => 'Needs attention.', 'status' => 'warning', 'icon' => 'alert-triangle'],
          ['title' => 'Destructive', 'description' => 'Failed step.', 'status' => 'destructive', 'icon' => 'x'],
          ['title' => 'Muted', 'description' => 'Upcoming step.', 'status' => 'muted', 'icon' => 'clock'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline :items="[
  ['title' => 'Default marker', 'description' => 'Uses the primary colour.'],
  ['title' => 'Success', 'description' => 'Completed step.', 'status' => 'success', 'icon' => 'check'],
  ['title' => 'Warning', 'description' => 'Needs attention.', 'status' => 'warning', 'icon' => 'alert-triangle'],
  ['title' => 'Destructive', 'description' => 'Failed step.', 'status' => 'destructive', 'icon' => 'x'],
  ['title' => 'Muted', 'description' => 'Upcoming step.', 'status' => 'muted', 'icon' => 'clock'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="future-past" :title="$c['examples']['future-past']['title']" :description="$c['examples']['future-past']['description'] ?? null" :note="$c['examples']['future-past']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::timeline :items="[
          ['date' => '2026-12-01', 'title' => 'Kickoff', 'description' => 'Project started.', 'status' => 'success'],
          ['date' => '2027-01-15', 'title' => 'Beta release', 'description' => 'Internal testing.', 'status' => 'warning'],
          ['date' => '2027-02-20', 'title' => 'Public launch', 'description' => 'Open to all users.', 'status' => 'muted'],
          ['date' => '2027-03-10', 'title' => 'Post-launch review', 'description' => 'Metrics and feedback.', 'status' => 'muted'],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::timeline :items="[
  ['date' => '2026-12-01', 'title' => 'Kickoff', 'description' => 'Project started.', 'status' => 'success'],
  ['date' => '2027-01-15', 'title' => 'Beta release', 'description' => 'Internal testing.', 'status' => 'warning'],
  ['date' => '2027-02-20', 'title' => 'Public launch', 'description' => 'Open to all users.', 'status' => 'muted'],
  ['date' => '2027-03-10', 'title' => 'Post-launch review', 'description' => 'Metrics and feedback.', 'status' => 'muted'],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'timeline',
  'title' => 'x-ui::timeline',
  'props' => [
    ['items', 'array', '[]'],
    ['orientation', 'string', 'vertical'],
    ['size', 'string', 'default'],
    ['class', 'string', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['—'],
  ],
])
</div>