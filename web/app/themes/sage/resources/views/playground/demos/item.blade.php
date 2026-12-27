@php
  $avatarImage = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><rect width="40" height="40" fill="#e2e8f0"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#475569" font-size="14">AB</text></svg>');

  $records = [
      ['title' => 'Design tokens', 'description' => 'Colour, spacing and radius tokens for the system.', 'status' => 'Active', 'meta' => 'Updated 2 h ago'],
      ['title' => 'Component audit', 'description' => 'Review variants, sizes and accessibility of every component.', 'status' => 'In review', 'meta' => 'Updated 1 d ago'],
      ['title' => 'Documentation site', 'description' => 'Write usage guides and API reference pages.', 'status' => 'Paused', 'meta' => 'Updated 3 d ago'],
  ];
@endphp

<div class="space-y-10">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Item is a composable row for structured records, settings, navigation targets and metadata. It is a building block, not a business entity: assemble Item Media, Item Content, Item Title, Item Description, Item Actions, Item Header and Item Footer to describe one record, then group records with Item Group and Item Separator. Item can render as a div or an anchor, so the same structure works for static rows and links.
  </p>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">What is Item</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>
        Item represents one row in a list of records. Each row has a consistent layout: optional media on the left, the main content in the middle, optional actions on the right, and optional full-width header or footer rows above or below them. The component handles alignment, spacing, focus rings and hover backgrounds, so you do not have to rebuild that layout for every screen.
      </p>
      <p>
        Use Item when the interface shows a collection of similar records that share a structure: account settings, projects, users, files, notifications, menu entries or task rows. It keeps rows aligned, readable and keyboard accessible, and it gives every row the same interactive behaviour.
      </p>
      <p>
        Item is a building block for structured rows and list items, not a finished business object. It does not know what a project, a user or a file is; it only provides the layout and states. The meaning comes from the content you place inside it.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Composition and structure</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>The default composition is:</p>
      <pre class="overflow-x-auto rounded-xl border border-border bg-muted/40 p-4 font-mono text-xs leading-relaxed text-foreground">Item
├── ItemMedia (optional)
├── ItemContent
│   ├── ItemTitle
│   └── ItemDescription
└── ItemActions (optional)</pre>
      <p>The extended composition adds full-width rows:</p>
      <pre class="overflow-x-auto rounded-xl border border-border bg-muted/40 p-4 font-mono text-xs leading-relaxed text-foreground">Item
├── ItemHeader (full width)
├── ItemMedia (optional)
├── ItemContent
│   ├── ItemTitle
│   └── ItemDescription
├── ItemActions (optional)
└── ItemFooter (full width)</pre>
      <p>
        ItemHeader and ItemFooter use full width, so they wrap to their own line even when media, content and actions sit on one row. Put metadata that belongs to the whole record there, such as status, timestamps or secondary links.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">When to use Item</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <ul class="list-disc space-y-1 pl-5">
        <li>Lists of records that share a structure, such as projects, users, files or notifications.</li>
        <li>Settings rows with a label, a short explanation and a control.</li>
        <li>Navigation rows such as menu entries or search results.</li>
        <li>Compact metadata rows inside a larger surface such as a dialog or a card.</li>
      </ul>
      <p class="font-medium text-foreground">When not to use Item</p>
      <ul class="list-disc space-y-1 pl-5">
        <li>When the content is a single self-contained surface with its own header, body and footer. Use Card instead.</li>
        <li>When you only need a short label or status. Use Badge or a plain span.</li>
        <li>When the row needs complex two-dimensional layout or many columns. Use Table instead.</li>
        <li>When the row must be a button with a single click target and no nested actions. A plain Button or a link is simpler.</li>
      </ul>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Item and related components</h2>
    <div class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <p>
        Item differs from Card, Badge and Table. Card is a self-contained surface with its own padding and sections. Item is a row inside a list and relies on Item Group for spacing and list semantics. Badge is a small status label and can live inside Item Actions or Item Header. Table is for dense, aligned columns of data; Item is for looser rows of records with mixed media and actions.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">A. Basic Item</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The smallest useful Item combines Item Media, Item Content with Item Title, and Item Actions. Variants change the border and background; size xs reduces padding for dense menus. The icon variant of Item Media sizes icons automatically.
    </p>
    <x-playground.example
      title="Basic items"
      description="Combine Item Media, Item Content, Item Title, Item Description and Item Actions. Variants default, outline and muted change the border and background; size xs reduces padding for dense menus."
      note="Item Group has role=&quot;list&quot;, so put Item elements directly inside it. Item Media variant icon sizes icons automatically; image variant crops images.">
      <x-slot:preview>
        <div class="grid max-w-xl gap-6">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="user" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Account settings</x-ui::item-title>
                <x-ui::item-description>Update your profile and preferences.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions><x-ui::button variant="ghost" size="sm">Open</x-ui::button></x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="muted">
              <x-ui::item-media variant="icon"><x-ui::icon name="bell" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Notifications</x-ui::item-title>
                <x-ui::item-description>Manage email and push notifications.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions><x-ui::badge variant="secondary">New</x-ui::badge></x-ui::item-actions>
            </x-ui::item>
            <x-ui::item-separator />
            <x-ui::item size="xs">
              <x-ui::item-media><x-ui::icon name="check" class="text-muted-foreground" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Compact item</x-ui::item-title>
                <x-ui::item-description>Extra small size for dense lists.</x-ui::item-description>
              </x-ui::item-content>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-6">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="user" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Account settings</x-ui::item-title>
        <x-ui::item-description>Update your profile and preferences.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions><x-ui::button variant="ghost" size="sm">Open</x-ui::button></x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="muted">
      <x-ui::item-media variant="icon"><x-ui::icon name="bell" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Notifications</x-ui::item-title>
        <x-ui::item-description>Manage email and push notifications.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions><x-ui::badge variant="secondary">New</x-ui::badge></x-ui::item-actions>
    </x-ui::item>
    <x-ui::item-separator />
    <x-ui::item size="xs">
      <x-ui::item-media><x-ui::icon name="check" class="text-muted-foreground" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Compact item</x-ui::item-title>
        <x-ui::item-description>Extra small size for dense lists.</x-ui::item-description>
      </x-ui::item-content>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">B. Project List</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      A realistic list of projects with name, description, status, extra information and an action. Different statuses use different Badge variants. The row stays readable even when the description is long.
    </p>
    <x-playground.example
      title="Projects with statuses"
      description="Each project is one Item. Status lives in Item Actions as a Badge; the meta line sits in Item Content. Use Item Group to keep spacing and list semantics consistent."
      note="Long descriptions clamp to two lines because Item Description uses line-clamp-2. Add a max width to the group when the list lives in a narrow column.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Design system</x-ui::item-title>
                <x-ui::item-description>Colour, spacing, radius and typography tokens for the whole product.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::badge>Active</x-ui::badge>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Component audit</x-ui::item-title>
                <x-ui::item-description>Review variants, sizes and accessibility of every component in the library.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::badge variant="secondary">In review</x-ui::badge>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Documentation site</x-ui::item-title>
                <x-ui::item-description>Write usage guides and API reference pages for every component.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::badge variant="outline">Paused</x-ui::badge>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="archive" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Legacy widgets</x-ui::item-title>
                <x-ui::item-description>Old widget set kept for backwards compatibility with older clients.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::badge variant="secondary">Archived</x-ui::badge>
              </x-ui::item-actions>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Design system</x-ui::item-title>
        <x-ui::item-description>Colour, spacing, radius and typography tokens for the whole product.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::badge>Active</x-ui::badge>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Component audit</x-ui::item-title>
        <x-ui::item-description>Review variants, sizes and accessibility of every component in the library.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::badge variant="secondary">In review</x-ui::badge>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Documentation site</x-ui::item-title>
        <x-ui::item-description>Write usage guides and API reference pages for every component.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::badge variant="outline">Paused</x-ui::badge>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="archive" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Legacy widgets</x-ui::item-title>
        <x-ui::item-description>Old widget set kept for backwards compatibility with older clients.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::badge variant="secondary">Archived</x-ui::badge>
      </x-ui::item-actions>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">C. User List</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      A list of users with avatars, name, email or role, extra metadata and actions. Avatars use fallback initials, so the example works without network images. Item Media variant image crops a real image when one is available.
    </p>
    <x-playground.example
      title="Users with avatars and actions"
      description="Use Avatar inside Item Media for user rows. Put the name in Item Title and the email or role in Item Description. Secondary metadata such as a join date fits in Item Actions or a second line."
      note="Item Media variant image assumes an img child and crops it to a square. For avatars, use the default media variant and place an Avatar inside it.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-media>
                <x-ui::avatar size="sm"><x-ui::avatar-fallback>AK</x-ui::avatar-fallback></x-ui::avatar>
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Anna Kovaleva</x-ui::item-title>
                <x-ui::item-description>anna@example.com · Design lead</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <span class="text-xs text-muted-foreground">Joined Jan 2024</span>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="mail" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media>
                <x-ui::avatar size="sm"><x-ui::avatar-fallback>MR</x-ui::avatar-fallback></x-ui::avatar>
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Maxim Romanov</x-ui::item-title>
                <x-ui::item-description>maxim@example.com · Engineer</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <span class="text-xs text-muted-foreground">Joined Mar 2024</span>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="mail" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="image">
                <img src="{{ $avatarImage }}" alt="Sofia Petrova" />
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Sofia Petrova</x-ui::item-title>
                <x-ui::item-description>sofia@example.com · Product manager</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <span class="text-xs text-muted-foreground">Joined Feb 2024</span>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="mail" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-media>
        <x-ui::avatar size="sm"><x-ui::avatar-fallback>AK</x-ui::avatar-fallback></x-ui::avatar>
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Anna Kovaleva</x-ui::item-title>
        <x-ui::item-description>anna@example.com · Design lead</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <span class="text-xs text-muted-foreground">Joined Jan 2024</span>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="mail" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media>
        <x-ui::avatar size="sm"><x-ui::avatar-fallback>MR</x-ui::avatar-fallback></x-ui::avatar>
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Maxim Romanov</x-ui::item-title>
        <x-ui::item-description>maxim@example.com · Engineer</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <span class="text-xs text-muted-foreground">Joined Mar 2024</span>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="mail" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="image">
        <img src="{{ $avatarImage }}" alt="Sofia Petrova" />
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Sofia Petrova</x-ui::item-title>
        <x-ui::item-description>sofia@example.com · Product manager</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <span class="text-xs text-muted-foreground">Joined Feb 2024</span>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="mail" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">D. File List</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      A list of files with type icons, name, size, modification date and actions. Different icons hint at the file type. The size and date sit in Item Content as a secondary line, or in Item Actions when the row is narrow.
    </p>
    <x-playground.example
      title="Files with type icons and actions"
      description="Use Item Media variant icon for file type icons. Keep the file name in Item Title and size and date in Item Description or a separate span. Put download and more actions in Item Actions."
      note="Item Media variant icon sets the icon size to size-4. Add a colour class to the icon when the file type needs emphasis.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="file-text" class="text-blue-500" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>quarterly-report.pdf</x-ui::item-title>
                <x-ui::item-description>2.4 MB · Modified 2 hours ago</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="image" class="text-emerald-500" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>hero-banner.png</x-ui::item-title>
                <x-ui::item-description>1.1 MB · Modified yesterday</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="archive" class="text-amber-500" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>assets.zip</x-ui::item-title>
                <x-ui::item-description>18.7 MB · Modified 3 days ago</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="file-code" class="text-violet-500" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>config.json</x-ui::item-title>
                <x-ui::item-description>4 KB · Modified 5 days ago</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
                <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="file-text" class="text-blue-500" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>quarterly-report.pdf</x-ui::item-title>
        <x-ui::item-description>2.4 MB · Modified 2 hours ago</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="image" class="text-emerald-500" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>hero-banner.png</x-ui::item-title>
        <x-ui::item-description>1.1 MB · Modified yesterday</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="archive" class="text-amber-500" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>assets.zip</x-ui::item-title>
        <x-ui::item-description>18.7 MB · Modified 3 days ago</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="file-code" class="text-violet-500" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>config.json</x-ui::item-title>
        <x-ui::item-description>4 KB · Modified 5 days ago</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="download" /></x-ui::button>
        <x-ui::button variant="ghost" size="icon-sm"><x-ui::icon name="ellipsis" /></x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">E. Settings List</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      A list of settings with an icon, a parameter name, an explanation and a control on the right. Switch and Checkbox from the library work inside Item Actions. Keep the control outside the link target when the row is clickable.
    </p>
    <x-playground.example
      title="Settings with switches"
      description="Place the setting name in Item Title and the explanation in Item Description. Put the Switch in Item Actions and give it an id so it can be labelled by the title."
      note="Switch is a real component with checked, disabled and size props. For a read-only row, replace the switch with a Badge or a chevron.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="mail" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Email notifications</x-ui::item-title>
                <x-ui::item-description>Receive an email when someone mentions you.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::switch checked id="setting-email" />
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="smartphone" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Push notifications</x-ui::item-title>
                <x-ui::item-description>Send push notifications to your mobile device.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::switch id="setting-push" />
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="moon" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Dark mode</x-ui::item-title>
                <x-ui::item-description>Use the dark colour theme across the interface.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::switch checked size="sm" id="setting-dark" />
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="shield-check" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Two-factor authentication</x-ui::item-title>
                <x-ui::item-description>Require a second factor when signing in.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::checkbox checked id="setting-2fa" />
              </x-ui::item-actions>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="mail" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Email notifications</x-ui::item-title>
        <x-ui::item-description>Receive an email when someone mentions you.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::switch checked id="setting-email" />
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="smartphone" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Push notifications</x-ui::item-title>
        <x-ui::item-description>Send push notifications to your mobile device.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::switch id="setting-push" />
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="moon" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Dark mode</x-ui::item-title>
        <x-ui::item-description>Use the dark colour theme across the interface.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::switch checked size="sm" id="setting-dark" />
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="shield-check" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Two-factor authentication</x-ui::item-title>
        <x-ui::item-description>Require a second factor when signing in.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::checkbox checked id="setting-2fa" />
      </x-ui::item-actions>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">F. Item Group</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Item Group gives a list role and consistent gaps. Item Separator draws a horizontal line between records. Use separators to divide sections, not every row, to avoid visual noise.
    </p>
    <x-playground.example
      title="Grouped items with separators"
      description="Wrap several Item elements in Item Group. Insert Item Separator between logical sections. The group reduces the gap for sm and xs sized items automatically."
      note="Item Group has role=&quot;list&quot;. Put Item elements directly inside it so the list semantics stay correct. Nested containers inside the group break that semantics.">
      <x-slot:preview>
        <div class="max-w-2xl space-y-6">
          <div>
            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Today</p>
            <x-ui::item-group>
              <x-ui::item variant="muted">
                <x-ui::item-media variant="icon"><x-ui::icon name="inbox" /></x-ui::item-media>
                <x-ui::item-content>
                  <x-ui::item-title>New message from design team</x-ui::item-title>
                  <x-ui::item-description>Review the latest component specs.</x-ui::item-description>
                </x-ui::item-content>
              </x-ui::item>
              <x-ui::item variant="muted">
                <x-ui::item-media variant="icon"><x-ui::icon name="calendar" /></x-ui::item-media>
                <x-ui::item-content>
                  <x-ui::item-title>Sprint planning at 10:00</x-ui::item-title>
                  <x-ui::item-description>Discuss goals for the next iteration.</x-ui::item-description>
                </x-ui::item-content>
              </x-ui::item>
            </x-ui::item-group>
          </div>
          <x-ui::item-separator />
          <div>
            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Earlier</p>
            <x-ui::item-group>
              <x-ui::item size="sm">
                <x-ui::item-media><x-ui::icon name="check" class="text-muted-foreground" /></x-ui::item-media>
                <x-ui::item-content>
                  <x-ui::item-title>Deployed v2.4.0</x-ui::item-title>
                  <x-ui::item-description>Production release completed.</x-ui::item-description>
                </x-ui::item-content>
              </x-ui::item>
              <x-ui::item size="sm">
                <x-ui::item-media><x-ui::icon name="git-pull-request" class="text-muted-foreground" /></x-ui::item-media>
                <x-ui::item-content>
                  <x-ui::item-title>Merged pull request #142</x-ui::item-title>
                  <x-ui::item-description>Added new chart tooltip behaviour.</x-ui::item-description>
                </x-ui::item-content>
              </x-ui::item>
            </x-ui::item-group>
          </div>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl space-y-6">
  <div>
    <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Today</p>
    <x-ui::item-group>
      <x-ui::item variant="muted">
        <x-ui::item-media variant="icon"><x-ui::icon name="inbox" /></x-ui::item-media>
        <x-ui::item-content>
          <x-ui::item-title>New message from design team</x-ui::item-title>
          <x-ui::item-description>Review the latest component specs.</x-ui::item-description>
        </x-ui::item-content>
      </x-ui::item>
      <x-ui::item variant="muted">
        <x-ui::item-media variant="icon"><x-ui::icon name="calendar" /></x-ui::item-media>
        <x-ui::item-content>
          <x-ui::item-title>Sprint planning at 10:00</x-ui::item-title>
          <x-ui::item-description>Discuss goals for the next iteration.</x-ui::item-description>
        </x-ui::item-content>
      </x-ui::item>
    </x-ui::item-group>
  </div>
  <x-ui::item-separator />
  <div>
    <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Earlier</p>
    <x-ui::item-group>
      <x-ui::item size="sm">
        <x-ui::item-media><x-ui::icon name="check" class="text-muted-foreground" /></x-ui::item-media>
        <x-ui::item-content>
          <x-ui::item-title>Deployed v2.4.0</x-ui::item-title>
          <x-ui::item-description>Production release completed.</x-ui::item-description>
        </x-ui::item-content>
      </x-ui::item>
      <x-ui::item size="sm">
        <x-ui::item-media><x-ui::icon name="git-pull-request" class="text-muted-foreground" /></x-ui::item-media>
        <x-ui::item-content>
          <x-ui::item-title>Merged pull request #142</x-ui::item-title>
          <x-ui::item-description>Added new chart tooltip behaviour.</x-ui::item-description>
        </x-ui::item-content>
      </x-ui::item>
    </x-ui::item-group>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">G. Rich Item</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The extended composition uses ItemHeader and ItemFooter for full-width metadata, while ItemMedia, ItemContent and ItemActions stay on the main row. This suits task cards, activity entries or records with a status and a timestamp.
    </p>
    <x-playground.example
      title="Task row with header and footer"
      description="ItemHeader holds the title and a status badge. ItemFooter holds timestamps and secondary links. The main row carries the avatar, description and primary action."
      note="ItemHeader and ItemFooter span the full width, so they always start a new line. Use them for metadata that belongs to the whole record, not to one column.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-header>
                <x-ui::item-title>Implement chart tooltip</x-ui::item-title>
                <x-ui::badge>Active</x-ui::badge>
              </x-ui::item-header>
              <x-ui::item-media>
                <x-ui::avatar size="sm"><x-ui::avatar-fallback>AK</x-ui::avatar-fallback></x-ui::avatar>
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-description>Unify tooltip behaviour across all chart types and add portal rendering.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="outline" size="sm">Open</x-ui::button>
              </x-ui::item-actions>
              <x-ui::item-footer>
                <span class="text-xs text-muted-foreground">Assigned to Anna Kovaleva</span>
                <span class="text-xs text-muted-foreground">Due in 2 days</span>
              </x-ui::item-footer>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-header>
                <x-ui::item-title>Write Item documentation</x-ui::item-title>
                <x-ui::badge variant="secondary">In review</x-ui::badge>
              </x-ui::item-header>
              <x-ui::item-media>
                <x-ui::avatar size="sm"><x-ui::avatar-fallback>MR</x-ui::avatar-fallback></x-ui::avatar>
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-description>Rework the Playground page with examples, API reference and guidance.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="outline" size="sm">Open</x-ui::button>
              </x-ui::item-actions>
              <x-ui::item-footer>
                <span class="text-xs text-muted-foreground">Assigned to Maxim Romanov</span>
                <span class="text-xs text-muted-foreground">Due tomorrow</span>
              </x-ui::item-footer>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-header>
        <x-ui::item-title>Implement chart tooltip</x-ui::item-title>
        <x-ui::badge>Active</x-ui::badge>
      </x-ui::item-header>
      <x-ui::item-media>
        <x-ui::avatar size="sm"><x-ui::avatar-fallback>AK</x-ui::avatar-fallback></x-ui::avatar>
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-description>Unify tooltip behaviour across all chart types and add portal rendering.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="outline" size="sm">Open</x-ui::button>
      </x-ui::item-actions>
      <x-ui::item-footer>
        <span class="text-xs text-muted-foreground">Assigned to Anna Kovaleva</span>
        <span class="text-xs text-muted-foreground">Due in 2 days</span>
      </x-ui::item-footer>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-header>
        <x-ui::item-title>Write Item documentation</x-ui::item-title>
        <x-ui::badge variant="secondary">In review</x-ui::badge>
      </x-ui::item-header>
      <x-ui::item-media>
        <x-ui::avatar size="sm"><x-ui::avatar-fallback>MR</x-ui::avatar-fallback></x-ui::avatar>
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-description>Rework the Playground page with examples, API reference and guidance.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="outline" size="sm">Open</x-ui::button>
      </x-ui::item-actions>
      <x-ui::item-footer>
        <span class="text-xs text-muted-foreground">Assigned to Maxim Romanov</span>
        <span class="text-xs text-muted-foreground">Due tomorrow</span>
      </x-ui::item-footer>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">H. Item without an icon and different media</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Item does not require media. Omit Item Media entirely when a row has no icon or avatar. When media is present, it can hold an icon, an avatar or a cropped image. The media variant controls sizing and cropping.
    </p>
    <x-playground.example
      title="No media and media variants"
      description="The first row has no media. The other rows show Item Media variant icon, a default media wrapper with an Avatar, and variant image with a cropped img."
      note="Item Media variant default is transparent and only provides alignment. Use it to wrap an avatar or a custom element without extra background.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item variant="outline">
              <x-ui::item-content>
                <x-ui::item-title>No media row</x-ui::item-title>
                <x-ui::item-description>Useful for plain text entries or short navigation rows.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="settings" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Icon media</x-ui::item-title>
                <x-ui::item-description>Variant icon sizes the icon automatically.</x-ui::item-description>
              </x-ui::item-content>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media>
                <x-ui::avatar size="sm"><x-ui::avatar-fallback>AB</x-ui::avatar-fallback></x-ui::avatar>
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Avatar media</x-ui::item-title>
                <x-ui::item-description>Default media variant wraps an avatar without extra styling.</x-ui::item-description>
              </x-ui::item-content>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="image">
                <img src="{{ $avatarImage }}" alt="Image media" />
              </x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Image media</x-ui::item-title>
                <x-ui::item-description>Variant image crops the img to a square.</x-ui::item-description>
              </x-ui::item-content>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item variant="outline">
      <x-ui::item-content>
        <x-ui::item-title>No media row</x-ui::item-title>
        <x-ui::item-description>Useful for plain text entries or short navigation rows.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="settings" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Icon media</x-ui::item-title>
        <x-ui::item-description>Variant icon sizes the icon automatically.</x-ui::item-description>
      </x-ui::item-content>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media>
        <x-ui::avatar size="sm"><x-ui::avatar-fallback>AB</x-ui::avatar-fallback></x-ui::avatar>
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Avatar media</x-ui::item-title>
        <x-ui::item-description>Default media variant wraps an avatar without extra styling.</x-ui::item-description>
      </x-ui::item-content>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="image">
        <img src="{{ $avatarImage }}" alt="Image media" />
      </x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Image media</x-ui::item-title>
        <x-ui::item-description>Variant image crops the img to a square.</x-ui::item-description>
      </x-ui::item-content>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">I. Interactive Item</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Item can render as an anchor by passing href or as=&quot;a&quot;. The whole row becomes the link, with a hover background and a focus ring. For rows with nested buttons, keep Item as a div and put the buttons in Item Actions. Do not nest a button inside an anchor.
    </p>
    <x-playground.example
      title="Linked rows and action rows"
      description="The first two rows are anchors with a chevron. The third row is a div with a button in Item Actions. Tab to focus a linked row; the focus ring comes from Item itself."
      note="Disabled state is not built in. Use aria-disabled and muted classes, or render the row as a div and disable the inner button.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            <x-ui::item href="#" variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="user" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Profile</x-ui::item-title>
                <x-ui::item-description>View and edit your profile.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
            </x-ui::item>
            <x-ui::item href="#" variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="settings" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Settings</x-ui::item-title>
                <x-ui::item-description>Manage your account settings.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline">
              <x-ui::item-media variant="icon"><x-ui::icon name="trash-2" class="text-destructive" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Delete project</x-ui::item-title>
                <x-ui::item-description>Remove this project and all its data.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions>
                <x-ui::button variant="destructive" size="sm">Delete</x-ui::button>
              </x-ui::item-actions>
            </x-ui::item>
            <x-ui::item variant="outline" aria-disabled="true" class="pointer-events-none opacity-60">
              <x-ui::item-media variant="icon"><x-ui::icon name="lock" /></x-ui::item-media>
              <x-ui::item-content>
                <x-ui::item-title>Locked item</x-ui::item-title>
                <x-ui::item-description>Not available for your account.</x-ui::item-description>
              </x-ui::item-content>
              <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
            </x-ui::item>
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::item-group>
    <x-ui::item href="#" variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="user" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Profile</x-ui::item-title>
        <x-ui::item-description>View and edit your profile.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
    </x-ui::item>
    <x-ui::item href="#" variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="settings" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Settings</x-ui::item-title>
        <x-ui::item-description>Manage your account settings.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline">
      <x-ui::item-media variant="icon"><x-ui::icon name="trash-2" class="text-destructive" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Delete project</x-ui::item-title>
        <x-ui::item-description>Remove this project and all its data.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions>
        <x-ui::button variant="destructive" size="sm">Delete</x-ui::button>
      </x-ui::item-actions>
    </x-ui::item>
    <x-ui::item variant="outline" aria-disabled="true" class="pointer-events-none opacity-60">
      <x-ui::item-media variant="icon"><x-ui::icon name="lock" /></x-ui::item-media>
      <x-ui::item-content>
        <x-ui::item-title>Locked item</x-ui::item-title>
        <x-ui::item-description>Not available for your account.</x-ui::item-description>
      </x-ui::item-content>
      <x-ui::item-actions><x-ui::icon name="chevron-right" class="size-4 text-muted-foreground" /></x-ui::item-actions>
    </x-ui::item>
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Choosing the right structure</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>Start with the smallest composition that fits the record:</p>
      <ul class="list-disc space-y-1 pl-5">
        <li><code>Item + ItemContent + ItemTitle</code> is enough for a short navigation entry or a simple label.</li>
        <li>Add <code>ItemMedia</code> when the row needs an icon, an avatar or an image.</li>
        <li>Add <code>ItemDescription</code> when the row needs a short explanation.</li>
        <li>Add <code>ItemActions</code> when the row needs buttons, badges or a trailing icon.</li>
        <li>Add <code>ItemHeader</code> and <code>ItemFooter</code> only when the record has metadata that spans the whole row, such as a status badge or a timestamp.</li>
      </ul>
      <p>
        Avoid putting everything into one row. If a record needs many columns of data, use Table. If it needs its own sections and padding, use Card.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Creating your own variants</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>
        You do not need to change the library to create new kinds of rows. Combine the available subcomponents and props. For example, a compact notification row can use size xs, a muted variant, an icon media and a badge in actions. A rich task row can use ItemHeader and ItemFooter. Keep the composition consistent across one list so rows align.
      </p>
      <p>
        Variants default, outline and muted change the border and background. Sizes default, sm and xs change spacing; default and sm use the same spacing, xs reduces it. Use xs only for dense menus or dropdowns.
      </p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Using Item in a real application</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Render a list from application data with a Blade loop. Keep the data mapping in the controller or a view composer, then loop in the template. The example below uses a small array defined in the template for clarity.
    </p>
    <x-playground.example
      title="Data-driven list"
      description="Define an array of records, then render one Item per record inside Item Group. Map each field to the right subcomponent."
      note="For a large list, paginate the data and render the loop inside a scroll area. Item itself has no virtualisation.">
      <x-slot:preview>
        <div class="max-w-2xl">
          <x-ui::item-group>
            @foreach ($records as $record)
              <x-ui::item variant="outline">
                <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
                <x-ui::item-content>
                  <x-ui::item-title>{{ $record['title'] }}</x-ui::item-title>
                  <x-ui::item-description>{{ $record['description'] }}</x-ui::item-description>
                </x-ui::item-content>
                <x-ui::item-actions>
                  <x-ui::badge variant="{{ $record['status'] === 'Active' ? '' : 'secondary' }}">{{ $record['status'] }}</x-ui::badge>
                  <span class="text-xs text-muted-foreground">{{ $record['meta'] }}</span>
                </x-ui::item-actions>
              </x-ui::item>
            @endforeach
          </x-ui::item-group>
        </div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
@php
  $records = [
      ['title' => 'Design tokens', 'description' => 'Colour, spacing and radius tokens for the system.', 'status' => 'Active', 'meta' => 'Updated 2 h ago'],
      ['title' => 'Component audit', 'description' => 'Review variants, sizes and accessibility of every component.', 'status' => 'In review', 'meta' => 'Updated 1 d ago'],
      ['title' => 'Documentation site', 'description' => 'Write usage guides and API reference pages.', 'status' => 'Paused', 'meta' => 'Updated 3 d ago'],
  ];
@endphp

<div class="max-w-2xl">
  <x-ui::item-group>
    @foreach ($records as $record)
      <x-ui::item variant="outline">
        <x-ui::item-media variant="icon"><x-ui::icon name="folder" /></x-ui::item-media>
        <x-ui::item-content>
          <x-ui::item-title>{{ $record['title'] }}</x-ui::item-title>
          <x-ui::item-description>{{ $record['description'] }}</x-ui::item-description>
        </x-ui::item-content>
        <x-ui::item-actions>
          <x-ui::badge variant="{{ $record['status'] === 'Active' ? '' : 'secondary' }}">{{ $record['status'] }}</x-ui::badge>
          <span class="text-xs text-muted-foreground">{{ $record['meta'] }}</span>
        </x-ui::item-actions>
      </x-ui::item>
    @endforeach
  </x-ui::item-group>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">Common mistakes</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <ul class="list-disc space-y-1 pl-5">
        <li>Nesting Item inside anything other than Item Group breaks list semantics. Put Item directly inside Item Group.</li>
        <li>Putting too much content in one row makes it unreadable. Split long records into several lines or use a Card.</li>
        <li>Using Item Actions for the main click target of a row. Item Actions is for secondary actions; make the whole row a link with href instead.</li>
        <li>Nesting a Button inside an Item that is rendered as an anchor. This produces invalid HTML. Keep Item as a div when it contains buttons.</li>
        <li>Using Item instead of Card for a self-contained surface with its own header, body and footer.</li>
        <li>Forgetting that Item Description clamps to two lines. Put long text in a separate block if it must all be visible.</li>
      </ul>
    </div>
  </section>

  @include('playground.partials.api', [
    'title' => 'x-ui::item',
    'description' => 'flexible row for records, settings or navigation targets.',
    'props' => [
      ['variant', 'string', 'default', 'default (transparent border), outline (border-border) or muted (transparent border, muted background).'],
      ['size', 'string', 'default', 'default, sm or xs. default and sm use the same spacing; xs reduces padding and gap.'],
      ['href', 'string|null', 'null', 'When set, renders an anchor instead of a div.'],
      ['as', 'string|null', 'null', 'Set to &quot;a&quot; to force anchor rendering even without href. href is required for the link target.'],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Item Media, Item Content, Item Actions, Item Header and Item Footer.'],
    ],
    'notes' => '<p class=&quot;font-medium text-foreground&quot;>Subcomponents</p>
      <ul class=&quot;mt-2 list-disc list-inside space-y-1&quot;>
        <li><code>x-ui::item-media</code> — prop <code>variant</code>: <code>default</code>, <code>icon</code> (icons default to size-4) or <code>image</code> (size-10, size-8 in sm, size-6 in xs, with object-cover).</li>
        <li><code>x-ui::item-content</code> — flex column; multiple content siblings become non-flexing after the first.</li>
        <li><code>x-ui::item-title</code> — single-line title with gap support for icons. <code>x-ui::item-description</code> — two-line muted description with link styling.</li>
        <li><code>x-ui::item-actions</code> — right-aligned action cluster. <code>x-ui::item-header</code> and <code>x-ui::item-footer</code> — full-width rows for metadata.</li>
        <li><code>x-ui::item-group</code> — wrapper with <code>role=&quot;list&quot;</code> and gaps (smaller for sm/xs data). <code>x-ui::item-separator</code> — prop <code>orientation</code> horizontal (default) or vertical.</li>
      </ul>
      <p class=&quot;mt-2&quot;>A11y: Item has no fixed role; Item Group provides <code>role=&quot;list&quot;</code>. Linked items are real anchors with focus ring and hover. Item itself is not a button: for clickable rows that are not navigation, add a button inside Item Actions or wrap the content in a button rather than putting click handlers on a div. Disabled state is not built in; use <code>aria-disabled</code> and muted classes.</p>
      <p class=&quot;mt-2&quot;>Limitations: there is no selected state, checkbox integration or expandable content. The hover background for anchors relies on the <code>[a]:hover:bg-muted</code> selector. Item is inline layout, not a floating panel, and is not portaled. Item Media image variant assumes an img child. Item size sm uses the same spacing as default.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-group',
    'description' => 'container for a list of Item elements.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Item elements (and Item Separator between sections).'],
    ],
    'notes' => '<p>Item Group renders a div with <code>role=&quot;list&quot;</code> and vertical gaps. The gap is smaller when items carry <code>data-size=&quot;sm&quot;</code> or <code>data-size=&quot;xs&quot;</code>. Put Item elements directly inside it to keep list semantics correct.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-separator',
    'description' => 'separator between Item elements or sections.',
    'props' => [
      ['orientation', 'string', 'horizontal', 'horizontal or vertical.'],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Item Separator renders a div with <code>role=&quot;separator&quot;</code>. Horizontal separators span the full width; vertical separators stretch to the height of their flex parent. Styling matches Separator.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-media',
    'description' => 'icon, avatar or image on the left of an Item.',
    'props' => [
      ['variant', 'string', 'default', 'default (transparent), icon (icons default to size-4) or image (size-10, size-8 in sm, size-6 in xs, with object-cover).'],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'An icon, an avatar or an img element.'],
    ],
    'notes' => '<p>Item Media aligns and shrinks correctly inside the row. With an Item Description present, it shifts down to align with the first line of text. Variant image assumes an img child and crops it to a square.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-content',
    'description' => 'main content column of an Item.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Item Title and Item Description (and other content).'],
    ],
    'notes' => '<p>Item Content is a flex column that grows to fill available space. When several Item Content siblings exist, only the first grows; the rest stay at their content width. The gap shrinks for xs sized items.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-title',
    'description' => 'title line of an Item.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Text or inline elements.'],
    ],
    'notes' => '<p>Item Title is a single-line element with line-clamp-1 and a small gap for inline icons. It is a styled div, not a heading; add your own heading structure when the row is a main page section.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-description',
    'description' => 'description line of an Item.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Text, with links styled automatically.'],
    ],
    'notes' => '<p>Item Description is a paragraph with line-clamp-2 and muted colour. Links inside it get an underline and a primary hover colour. The font size shrinks for xs sized items.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-actions',
    'description' => 'right-aligned action cluster of an Item.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Buttons, badges, icons or metadata.'],
    ],
    'notes' => '<p>Item Actions is a flex row aligned to the right. Place secondary actions there, such as buttons, badges or a trailing chevron. Keep the main navigation target on the Item itself, not inside this cluster.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-header',
    'description' => 'full-width header row of an Item.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Title, badge or metadata spanning the whole row.'],
    ],
    'notes' => '<p>Item Header spans the full width and wraps to its own line. Use it for a title and status that belong to the whole record. It is a flex row with space between its children.</p>',
  ])

  @include('playground.partials.api', [
    'title' => 'x-ui::item-footer',
    'description' => 'full-width footer row of an Item.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Timestamps, links or metadata spanning the whole row.'],
    ],
    'notes' => '<p>Item Footer spans the full width and wraps to its own line. Use it for timestamps and secondary links that belong to the whole record.</p>',
  ])
</div>