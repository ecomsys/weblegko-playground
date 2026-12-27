<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Card groups related information and actions in a bordered surface. Use it to present a single object such as an account, a project or a form. Card is only layout: compose it from Card Header, Card Title, Card Description, Card Action, Card Content and Card Footer. The size prop switches between default and compact spacing, and the header adapts its grid when Card Action or Card Description is present.
  </p>

  <x-playground.example
    title="Basic card"
    description="A login card with a title, description, a header action, a form in Card Content and two buttons in Card Footer. Card Action is placed in the top-right corner of the header grid."
    note="Card uses data-slot=&quot;card&quot; and data-size. Card Footer has a top border and a muted background when it is the last child; Card Root removes its bottom padding in that case.">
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
    title="Small size and media"
    description="size=&quot;sm&quot; reduces the card spacing and title size. When an image or media block is the first or last child of Card, the root removes the top or bottom padding and rounds its corners automatically."
    note="Use a real img element or a block with the same size to get the automatic edge rounding. Add overflow-hidden to the Card or media if your media can overflow its box.">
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
    title="Card with border header and action footer"
    description="Add border-b to Card Header to separate the heading from the body, and give Card Footer a custom layout for actions. Card Footer uses flex items-center by default, so justify-between or flex-col work for button rows."
    note="Card Header switches to a two-column grid when Card Action is present, so a button or badge in Card Action stays aligned with the title and description.">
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
    'title' => 'x-ui::card',
    'description' => 'bordered surface that groups related content and actions.',
    'props' => [
      ['size', 'string', "default", "default or sm. sm reduces --card-spacing and the Card Title font size."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Card Header, Card Content, Card Footer, Card Action and optional media.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents (no own props; accept class and HTML attributes unless noted)</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::card-header</code> — header region; uses a container query grid and switches to <code>[1fr_auto]</code> columns when a Card Action is inside, adding a second row when Card Description is present. Add <code>border-b</code> for a separated header.</li>
        <li><code>x-ui::card-title</code> — heading text; <code>font-heading text-base</code>, smaller in <code>size=&quot;sm&quot;</code>.</li>
        <li><code>x-ui::card-description</code> — muted supporting text.</li>
        <li><code>x-ui::card-action</code> — top-right header slot: a link, badge or button. It spans the two header rows when a description exists.</li>
        <li><code>x-ui::card-content</code> — body region with horizontal card padding.</li>
        <li><code>x-ui::card-footer</code> — footer with top border and <code>bg-muted/50</code>; flex row by default. The Card root moves its bottom padding to the footer when the footer is the last child.</li>
      </ul>
      <p class="mt-2">A11y and behavior: Card is a plain container with no roles, focus or keyboard behavior. Use semantic elements inside: headings for titles, real buttons and links, labels bound to inputs. The root has no interactive state and emits no events; interactive controls inside manage their own state. If a whole card must be clickable, wrap its main action in a link or button rather than putting a click handler on a div.</p>
      <p class="mt-2">Limitations: When an <code>img</code> is the first or last child, Card rounds its corners and removes the matching padding; other media types need the same classes on the wrapper. Card has no built-in selected, disabled or hover states; add classes such as <code>hover:bg-muted/30</code> and <code>aria-disabled</code> yourself when needed. <code>size</code> accepts only <code>default</code> and <code>sm</code>; other values fall back to the default spacing because only <code>data-[size=sm]</code> is styled.</p>',
  ])
</div>
