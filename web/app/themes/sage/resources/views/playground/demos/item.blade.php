@php
$c = app(\App\Content\ContentRepository::class)->demo('item')
@endphp
@php
  $avatarImage = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><rect width="40" height="40" fill="#e2e8f0"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#475569" font-size="14">AB</text></svg>');

  $records = [
      ['title' => 'Design tokens', 'description' => 'Colour, spacing and radius tokens for the system.', 'status' => 'Active', 'meta' => 'Updated 2 h ago'],
      ['title' => 'Component audit', 'description' => 'Review variants, sizes and accessibility of every component.', 'status' => 'In review', 'meta' => 'Updated 1 d ago'],
      ['title' => 'Documentation site', 'description' => 'Write usage guides and API reference pages.', 'status' => 'Paused', 'meta' => 'Updated 3 d ago'],
  ];
@endphp

<div class="space-y-10">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h21'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p2'] !!}</p>
      <p>{!! $c['prose']['p3'] !!}</p>
      <p>{!! $c['prose']['p4'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h22'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p5'] !!}</p>
      <pre class="overflow-x-auto rounded-xl border border-border bg-muted/40 p-4 font-mono text-xs leading-relaxed text-foreground">Item
├── ItemMedia (optional)
├── ItemContent
│   ├── ItemTitle
│   └── ItemDescription
└── ItemActions (optional)</pre>
      <p>{!! $c['prose']['p6'] !!}</p>
      <pre class="overflow-x-auto rounded-xl border border-border bg-muted/40 p-4 font-mono text-xs leading-relaxed text-foreground">Item
├── ItemHeader (full width)
├── ItemMedia (optional)
├── ItemContent
│   ├── ItemTitle
│   └── ItemDescription
├── ItemActions (optional)
└── ItemFooter (full width)</pre>
      <p>{!! $c['prose']['p7'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h23'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <ul class="list-disc space-y-1 pl-5">
        <li>{!! $c['prose']['li1'] !!}</li>
        <li>{!! $c['prose']['li2'] !!}</li>
        <li>{!! $c['prose']['li3'] !!}</li>
        <li>{!! $c['prose']['li4'] !!}</li>
      </ul>
      <p class="font-medium text-foreground">{!! $c['prose']['p8'] !!}</p>
      <ul class="list-disc space-y-1 pl-5">
        <li>{!! $c['prose']['li5'] !!}</li>
        <li>{!! $c['prose']['li6'] !!}</li>
        <li>{!! $c['prose']['li7'] !!}</li>
        <li>{!! $c['prose']['li8'] !!}</li>
      </ul>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h24'] !!}</h2>
    <div class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p9'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h25'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p10'] !!}</p>
    <x-playground.example
  id="basic-items"
  :title="$c['examples']['basic-items']['title']"
  :description="$c['examples']['basic-items']['description'] ?? null"
  :note="$c['examples']['basic-items']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h26'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p11'] !!}</p>
    <x-playground.example
  id="projects-with-statuses"
  :title="$c['examples']['projects-with-statuses']['title']"
  :description="$c['examples']['projects-with-statuses']['description'] ?? null"
  :note="$c['examples']['projects-with-statuses']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h27'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p12'] !!}</p>
    <x-playground.example
  id="users-with-avatars-and-actions"
  :title="$c['examples']['users-with-avatars-and-actions']['title']"
  :description="$c['examples']['users-with-avatars-and-actions']['description'] ?? null"
  :note="$c['examples']['users-with-avatars-and-actions']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h28'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p13'] !!}</p>
    <x-playground.example
  id="files-with-type-icons-and-actions"
  :title="$c['examples']['files-with-type-icons-and-actions']['title']"
  :description="$c['examples']['files-with-type-icons-and-actions']['description'] ?? null"
  :note="$c['examples']['files-with-type-icons-and-actions']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h29'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p14'] !!}</p>
    <x-playground.example
  id="settings-with-switches"
  :title="$c['examples']['settings-with-switches']['title']"
  :description="$c['examples']['settings-with-switches']['description'] ?? null"
  :note="$c['examples']['settings-with-switches']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h210'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p15'] !!}</p>
    <x-playground.example
  id="grouped-items-with-separators"
  :title="$c['examples']['grouped-items-with-separators']['title']"
  :description="$c['examples']['grouped-items-with-separators']['description'] ?? null"
  :note="$c['examples']['grouped-items-with-separators']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h211'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p16'] !!}</p>
    <x-playground.example
  id="task-row-with-header-and-footer"
  :title="$c['examples']['task-row-with-header-and-footer']['title']"
  :description="$c['examples']['task-row-with-header-and-footer']['description'] ?? null"
  :note="$c['examples']['task-row-with-header-and-footer']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h212'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p17'] !!}</p>
    <x-playground.example
  id="no-media-and-media-variants"
  :title="$c['examples']['no-media-and-media-variants']['title']"
  :description="$c['examples']['no-media-and-media-variants']['description'] ?? null"
  :note="$c['examples']['no-media-and-media-variants']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h213'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p18'] !!}</p>
    <x-playground.example
  id="linked-rows-and-action-rows"
  :title="$c['examples']['linked-rows-and-action-rows']['title']"
  :description="$c['examples']['linked-rows-and-action-rows']['description'] ?? null"
  :note="$c['examples']['linked-rows-and-action-rows']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h214'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p19'] !!}</p>
      <ul class="list-disc space-y-1 pl-5">
        <li>{!! $c['prose']['li9'] !!}</li>
        <li>{!! $c['prose']['li10'] !!}</li>
        <li>{!! $c['prose']['li11'] !!}</li>
        <li>{!! $c['prose']['li12'] !!}</li>
        <li>{!! $c['prose']['li13'] !!}</li>
      </ul>
      <p>{!! $c['prose']['p20'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h215'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p21'] !!}</p>
      <p>{!! $c['prose']['p22'] !!}</p>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h216'] !!}</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p23'] !!}</p>
    <x-playground.example
  id="data-driven-list"
  :title="$c['examples']['data-driven-list']['title']"
  :description="$c['examples']['data-driven-list']['description'] ?? null"
  :note="$c['examples']['data-driven-list']['note'] ?? null"
>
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
    <h2 class="text-lg font-semibold tracking-tight">{!! $c['prose']['h217'] !!}</h2>
    <div class="max-w-3xl space-y-3 text-sm leading-relaxed text-muted-foreground">
      <ul class="list-disc space-y-1 pl-5">
        <li>{!! $c['prose']['li14'] !!}</li>
        <li>{!! $c['prose']['li15'] !!}</li>
        <li>{!! $c['prose']['li16'] !!}</li>
        <li>{!! $c['prose']['li17'] !!}</li>
        <li>{!! $c['prose']['li18'] !!}</li>
        <li>{!! $c['prose']['li19'] !!}</li>
      </ul>
    </div>
  </section>

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item',
  'props' => [
    ['variant', 'string', 'default'],
    ['size', 'string', 'default'],
    ['href', 'string|null', 'null'],
    ['as', 'string|null', 'null'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-group',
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

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-separator',
  'props' => [
    ['orientation', 'string', 'horizontal'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-media',
  'props' => [
    ['variant', 'string', 'default'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-content',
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

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-title',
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

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-description',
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

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-actions',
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

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-header',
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

  @include('playground.partials.api', [
  'demo' => 'item',
  'title' => 'x-ui::item-footer',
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