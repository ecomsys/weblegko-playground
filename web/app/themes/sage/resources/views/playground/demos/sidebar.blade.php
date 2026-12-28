@php
$c = app(\App\Content\ContentRepository::class)->demo('sidebar')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-collapsible-sidebar"
  :title="$c['examples']['basic-collapsible-sidebar']['title']"
  :description="$c['examples']['basic-collapsible-sidebar']['description'] ?? null"
  :note="$c['examples']['basic-collapsible-sidebar']['note'] ?? null"
>
    <x-slot:preview>
      <div class="relative isolate h-[24rem] w-full overflow-hidden rounded-xl border border-border [&_[data-slot=sidebar-container]]:absolute [&_[data-slot=sidebar-container]]:h-full">
        <x-ui::sidebar-provider :persist="false">
          <x-ui::sidebar collapsible="icon">
            <x-ui::sidebar-header>
              <x-ui::sidebar-menu>
                <x-ui::sidebar-menu-item>
                  <x-ui::sidebar-menu-button tooltip="Acme Inc">
                    <x-ui::icon name="box" />
                    <span class="truncate font-semibold">Acme Inc</span>
                  </x-ui::sidebar-menu-button>
                  <x-ui::sidebar-menu-action aria-label="More"><x-ui::icon name="more-horizontal" /></x-ui::sidebar-menu-action>
                </x-ui::sidebar-menu-item>
              </x-ui::sidebar-menu>
            </x-ui::sidebar-header>
            <x-ui::sidebar-content>
              <x-ui::sidebar-group>
                <x-ui::sidebar-group-label>Application</x-ui::sidebar-group-label>
                <x-ui::sidebar-group-action aria-label="Add"><x-ui::icon name="plus" /></x-ui::sidebar-group-action>
                <x-ui::sidebar-group-content>
                  <x-ui::sidebar-menu>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" :active="true" tooltip="Home">
                        <x-ui::icon name="home" /><span>Home</span>
                      </x-ui::sidebar-menu-button>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Inbox">
                        <x-ui::icon name="mail" /><span>Inbox</span>
                      </x-ui::sidebar-menu-button>
                      <x-ui::sidebar-menu-badge>12</x-ui::sidebar-menu-badge>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Settings">
                        <x-ui::icon name="search" /><span>Settings</span>
                      </x-ui::sidebar-menu-button>
                      <x-ui::sidebar-menu-sub>
                        <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo">Profile</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                        <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo" :active="true">Billing</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                      </x-ui::sidebar-menu-sub>
                    </x-ui::sidebar-menu-item>
                  </x-ui::sidebar-menu>
                </x-ui::sidebar-group-content>
              </x-ui::sidebar-group>
              <x-ui::sidebar-separator />
              <x-ui::sidebar-group>
                <x-ui::sidebar-group-label>Loading state</x-ui::sidebar-group-label>
                <x-ui::sidebar-group-content>
                  <x-ui::sidebar-menu>
                    <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
                  </x-ui::sidebar-menu>
                </x-ui::sidebar-group-content>
              </x-ui::sidebar-group>
            </x-ui::sidebar-content>
            <x-ui::sidebar-footer>
              <x-ui::sidebar-menu>
                <x-ui::sidebar-menu-item>
                  <x-ui::sidebar-menu-button tooltip="Account">
                    <x-ui::avatar size="sm"><x-ui::avatar-fallback>AC</x-ui::avatar-fallback></x-ui::avatar>
                    <span>Account</span>
                  </x-ui::sidebar-menu-button>
                </x-ui::sidebar-menu-item>
              </x-ui::sidebar-menu>
            </x-ui::sidebar-footer>
            <x-ui::sidebar-rail />
          </x-ui::sidebar>
          <x-ui::sidebar-inset>
            <header class="flex h-12 shrink-0 items-center gap-2 border-b border-border px-3">
              <x-ui::sidebar-trigger />
              <span class="text-sm font-medium">Sidebar demo</span>
            </header>
            <div class="p-4 text-sm text-muted-foreground">Use the trigger or Ctrl/Cmd+B to collapse the sidebar.</div>
          </x-ui::sidebar-inset>
        </x-ui::sidebar-provider>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="relative isolate h-[24rem] w-full overflow-hidden rounded-xl border border-border [&_[data-slot=sidebar-container]]:absolute [&_[data-slot=sidebar-container]]:h-full">
  <x-ui::sidebar-provider :persist="false">
    <x-ui::sidebar collapsible="icon">
      <x-ui::sidebar-header>
        <x-ui::sidebar-menu>
          <x-ui::sidebar-menu-item>
            <x-ui::sidebar-menu-button tooltip="Acme Inc">
              <x-ui::icon name="box" />
              <span class="truncate font-semibold">Acme Inc</span>
            </x-ui::sidebar-menu-button>
            <x-ui::sidebar-menu-action aria-label="More"><x-ui::icon name="more-horizontal" /></x-ui::sidebar-menu-action>
          </x-ui::sidebar-menu-item>
        </x-ui::sidebar-menu>
      </x-ui::sidebar-header>
      <x-ui::sidebar-content>
        <x-ui::sidebar-group>
          <x-ui::sidebar-group-label>Application</x-ui::sidebar-group-label>
          <x-ui::sidebar-group-action aria-label="Add"><x-ui::icon name="plus" /></x-ui::sidebar-group-action>
          <x-ui::sidebar-group-content>
            <x-ui::sidebar-menu>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" :active="true" tooltip="Home">
                  <x-ui::icon name="home" /><span>Home</span>
                </x-ui::sidebar-menu-button>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Inbox">
                  <x-ui::icon name="mail" /><span>Inbox</span>
                </x-ui::sidebar-menu-button>
                <x-ui::sidebar-menu-badge>12</x-ui::sidebar-menu-badge>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Settings">
                  <x-ui::icon name="search" /><span>Settings</span>
                </x-ui::sidebar-menu-button>
                <x-ui::sidebar-menu-sub>
                  <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo">Profile</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                  <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo" :active="true">Billing</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                </x-ui::sidebar-menu-sub>
              </x-ui::sidebar-menu-item>
            </x-ui::sidebar-menu>
          </x-ui::sidebar-group-content>
        </x-ui::sidebar-group>
        <x-ui::sidebar-separator />
        <x-ui::sidebar-group>
          <x-ui::sidebar-group-label>Loading state</x-ui::sidebar-group-label>
          <x-ui::sidebar-group-content>
            <x-ui::sidebar-menu>
              <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
            </x-ui::sidebar-menu>
          </x-ui::sidebar-group-content>
        </x-ui::sidebar-group>
      </x-ui::sidebar-content>
      <x-ui::sidebar-footer>
        <x-ui::sidebar-menu>
          <x-ui::sidebar-menu-item>
            <x-ui::sidebar-menu-button tooltip="Account">
              <x-ui::avatar size="sm"><x-ui::avatar-fallback>AC</x-ui::avatar-fallback></x-ui::avatar>
              <span>Account</span>
            </x-ui::sidebar-menu-button>
          </x-ui::sidebar-menu-item>
        </x-ui::sidebar-menu>
      </x-ui::sidebar-footer>
      <x-ui::sidebar-rail />
    </x-ui::sidebar>
    <x-ui::sidebar-inset>
      <header class="flex h-12 shrink-0 items-center gap-2 border-b border-border px-3">
        <x-ui::sidebar-trigger />
        <span class="text-sm font-medium">Sidebar demo</span>
      </header>
      <div class="p-4 text-sm text-muted-foreground">Use the trigger or Ctrl/Cmd+B to collapse the sidebar.</div>
    </x-ui::sidebar-inset>
  </x-ui::sidebar-provider>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="floating-sidebar-on-the-right-with-menu-states"
  :title="$c['examples']['floating-sidebar-on-the-right-with-menu-states']['title']"
  :description="$c['examples']['floating-sidebar-on-the-right-with-menu-states']['description'] ?? null"
  :note="$c['examples']['floating-sidebar-on-the-right-with-menu-states']['note'] ?? null"
>
    <x-slot:preview>
      <div class="relative isolate h-[24rem] w-full overflow-hidden rounded-xl border border-border [&_[data-slot=sidebar-container]]:absolute [&_[data-slot=sidebar-container]]:h-full">
        <x-ui::sidebar-provider :persist="false">
          <x-ui::sidebar side="right" variant="floating" collapsible="offcanvas">
            <x-ui::sidebar-header>
              <x-ui::sidebar-menu>
                <x-ui::sidebar-menu-item>
                  <x-ui::sidebar-menu-button size="lg" tooltip="Workspace">
                    <x-ui::icon name="box" />
                    <span class="truncate font-semibold">Workspace</span>
                  </x-ui::sidebar-menu-button>
                  <x-ui::sidebar-menu-action :show-on-hover="true" aria-label="Settings"><x-ui::icon name="search" /></x-ui::sidebar-menu-action>
                </x-ui::sidebar-menu-item>
              </x-ui::sidebar-menu>
            </x-ui::sidebar-header>
            <x-ui::sidebar-content>
              <x-ui::sidebar-group>
                <x-ui::sidebar-group-label>Navigation</x-ui::sidebar-group-label>
                <x-ui::sidebar-group-content>
                  <x-ui::sidebar-menu>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" variant="outline" size="sm" :active="true" tooltip="Overview">
                        <x-ui::icon name="home" /><span>Overview</span>
                      </x-ui::sidebar-menu-button>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Messages">
                        <x-ui::icon name="mail" /><span>Messages</span>
                      </x-ui::sidebar-menu-button>
                      <x-ui::sidebar-menu-badge>5</x-ui::sidebar-menu-badge>
                      <x-ui::sidebar-menu-action :show-on-hover="true" aria-label="More"><x-ui::icon name="more-horizontal" /></x-ui::sidebar-menu-action>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button disabled tooltip="Archived">
                        <x-ui::icon name="box" /><span>Archived</span>
                      </x-ui::sidebar-menu-button>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button tooltip="Projects">
                        <x-ui::icon name="calendar" /><span>Projects</span>
                      </x-ui::sidebar-menu-button>
                      <x-ui::sidebar-menu-sub>
                        <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo">Website redesign</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                        <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo" size="sm" :active="true">Mobile app</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                      </x-ui::sidebar-menu-sub>
                    </x-ui::sidebar-menu-item>
                  </x-ui::sidebar-menu>
                </x-ui::sidebar-group-content>
              </x-ui::sidebar-group>
              <x-ui::sidebar-separator />
              <x-ui::sidebar-group>
                <x-ui::sidebar-group-label>Team</x-ui::sidebar-group-label>
                <x-ui::sidebar-group-content>
                  <x-ui::sidebar-menu>
                    <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
                  </x-ui::sidebar-menu>
                </x-ui::sidebar-group-content>
              </x-ui::sidebar-group>
            </x-ui::sidebar-content>
            <x-ui::sidebar-footer>
              <x-ui::sidebar-menu>
                <x-ui::sidebar-menu-item>
                  <x-ui::sidebar-menu-button size="sm" tooltip="Account">
                    <x-ui::avatar size="sm"><x-ui::avatar-fallback>AC</x-ui::avatar-fallback></x-ui::avatar>
                    <span>Account</span>
                  </x-ui::sidebar-menu-button>
                </x-ui::sidebar-menu-item>
              </x-ui::sidebar-menu>
            </x-ui::sidebar-footer>
          </x-ui::sidebar>
          <x-ui::sidebar-inset>
            <header class="flex h-12 shrink-0 items-center gap-2 border-b border-border px-3">
              <x-ui::sidebar-trigger />
              <span class="text-sm font-medium">Right floating sidebar</span>
            </header>
            <div class="p-4 text-sm text-muted-foreground">The sidebar opens from the right as a floating panel.</div>
          </x-ui::sidebar-inset>
        </x-ui::sidebar-provider>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="relative isolate h-[24rem] w-full overflow-hidden rounded-xl border border-border [&_[data-slot=sidebar-container]]:absolute [&_[data-slot=sidebar-container]]:h-full">
  <x-ui::sidebar-provider :persist="false">
    <x-ui::sidebar side="right" variant="floating" collapsible="offcanvas">
      <x-ui::sidebar-header>
        <x-ui::sidebar-menu>
          <x-ui::sidebar-menu-item>
            <x-ui::sidebar-menu-button size="lg" tooltip="Workspace">
              <x-ui::icon name="box" />
              <span class="truncate font-semibold">Workspace</span>
            </x-ui::sidebar-menu-button>
            <x-ui::sidebar-menu-action :show-on-hover="true" aria-label="Settings"><x-ui::icon name="search" /></x-ui::sidebar-menu-action>
          </x-ui::sidebar-menu-item>
        </x-ui::sidebar-menu>
      </x-ui::sidebar-header>
      <x-ui::sidebar-content>
        <x-ui::sidebar-group>
          <x-ui::sidebar-group-label>Navigation</x-ui::sidebar-group-label>
          <x-ui::sidebar-group-content>
            <x-ui::sidebar-menu>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" variant="outline" size="sm" :active="true" tooltip="Overview">
                  <x-ui::icon name="home" /><span>Overview</span>
                </x-ui::sidebar-menu-button>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Messages">
                  <x-ui::icon name="mail" /><span>Messages</span>
                </x-ui::sidebar-menu-button>
                <x-ui::sidebar-menu-badge>5</x-ui::sidebar-menu-badge>
                <x-ui::sidebar-menu-action :show-on-hover="true" aria-label="More"><x-ui::icon name="more-horizontal" /></x-ui::sidebar-menu-action>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button disabled tooltip="Archived">
                  <x-ui::icon name="box" /><span>Archived</span>
                </x-ui::sidebar-menu-button>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button tooltip="Projects">
                  <x-ui::icon name="calendar" /><span>Projects</span>
                </x-ui::sidebar-menu-button>
                <x-ui::sidebar-menu-sub>
                  <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo">Website redesign</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                  <x-ui::sidebar-menu-sub-item><x-ui::sidebar-menu-sub-button href="#sidebar-demo" size="sm" :active="true">Mobile app</x-ui::sidebar-menu-sub-button></x-ui::sidebar-menu-sub-item>
                </x-ui::sidebar-menu-sub>
              </x-ui::sidebar-menu-item>
            </x-ui::sidebar-menu>
          </x-ui::sidebar-group-content>
        </x-ui::sidebar-group>
        <x-ui::sidebar-separator />
        <x-ui::sidebar-group>
          <x-ui::sidebar-group-label>Team</x-ui::sidebar-group-label>
          <x-ui::sidebar-group-content>
            <x-ui::sidebar-menu>
              <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item><x-ui::sidebar-menu-skeleton show-icon /></x-ui::sidebar-menu-item>
            </x-ui::sidebar-menu>
          </x-ui::sidebar-group-content>
        </x-ui::sidebar-group>
      </x-ui::sidebar-content>
      <x-ui::sidebar-footer>
        <x-ui::sidebar-menu>
          <x-ui::sidebar-menu-item>
            <x-ui::sidebar-menu-button size="sm" tooltip="Account">
              <x-ui::avatar size="sm"><x-ui::avatar-fallback>AC</x-ui::avatar-fallback></x-ui::avatar>
              <span>Account</span>
            </x-ui::sidebar-menu-button>
          </x-ui::sidebar-menu-item>
        </x-ui::sidebar-menu>
      </x-ui::sidebar-footer>
    </x-ui::sidebar>
    <x-ui::sidebar-inset>
      <header class="flex h-12 shrink-0 items-center gap-2 border-b border-border px-3">
        <x-ui::sidebar-trigger />
        <span class="text-sm font-medium">Right floating sidebar</span>
      </header>
      <div class="p-4 text-sm text-muted-foreground">The sidebar opens from the right as a floating panel.</div>
    </x-ui::sidebar-inset>
  </x-ui::sidebar-provider>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="inset-variant-search-and-collapsed-initial-state"
  :title="$c['examples']['inset-variant-search-and-collapsed-initial-state']['title']"
  :description="$c['examples']['inset-variant-search-and-collapsed-initial-state']['description'] ?? null"
  :note="$c['examples']['inset-variant-search-and-collapsed-initial-state']['note'] ?? null"
>
    <x-slot:preview>
      <div class="relative isolate h-[24rem] w-full overflow-hidden rounded-xl border border-border [&_[data-slot=sidebar-container]]:absolute [&_[data-slot=sidebar-container]]:h-full">
        <x-ui::sidebar-provider :open="false" :persist="false">
          <x-ui::sidebar variant="inset" collapsible="icon">
            <x-ui::sidebar-header>
              <x-ui::sidebar-menu>
                <x-ui::sidebar-menu-item>
                  <x-ui::sidebar-menu-button tooltip="Dashboard">
                    <x-ui::icon name="home" /><span class="font-semibold">Dashboard</span>
                  </x-ui::sidebar-menu-button>
                </x-ui::sidebar-menu-item>
              </x-ui::sidebar-menu>
            </x-ui::sidebar-header>
            <x-ui::sidebar-content>
              <x-ui::sidebar-group>
                <x-ui::sidebar-group-label>Search</x-ui::sidebar-group-label>
                <x-ui::sidebar-group-content>
                  <x-ui::sidebar-input placeholder="Search pages..." aria-label="Search pages" />
                </x-ui::sidebar-group-content>
              </x-ui::sidebar-group>
              <x-ui::sidebar-separator />
              <x-ui::sidebar-group>
                <x-ui::sidebar-group-label>Pages</x-ui::sidebar-group-label>
                <x-ui::sidebar-group-content>
                  <x-ui::sidebar-menu>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" :active="true" tooltip="Home">
                        <x-ui::icon name="home" /><span>Home</span>
                      </x-ui::sidebar-menu-button>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Calendar">
                        <x-ui::icon name="calendar" /><span>Calendar</span>
                      </x-ui::sidebar-menu-button>
                    </x-ui::sidebar-menu-item>
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Inbox">
                        <x-ui::icon name="mail" /><span>Inbox</span>
                      </x-ui::sidebar-menu-button>
                      <x-ui::sidebar-menu-badge>3</x-ui::sidebar-menu-badge>
                    </x-ui::sidebar-menu-item>
                  </x-ui::sidebar-menu>
                </x-ui::sidebar-group-content>
              </x-ui::sidebar-group>
            </x-ui::sidebar-content>
            <x-ui::sidebar-footer>
              <x-ui::sidebar-menu>
                <x-ui::sidebar-menu-item>
                  <x-ui::sidebar-menu-button tooltip="Account">
                    <x-ui::avatar size="sm"><x-ui::avatar-fallback>AC</x-ui::avatar-fallback></x-ui::avatar>
                    <span>Account</span>
                  </x-ui::sidebar-menu-button>
                </x-ui::sidebar-menu-item>
              </x-ui::sidebar-menu>
            </x-ui::sidebar-footer>
            <x-ui::sidebar-rail />
          </x-ui::sidebar>
          <x-ui::sidebar-inset>
            <header class="flex h-12 shrink-0 items-center gap-2 border-b border-border px-3">
              <x-ui::sidebar-trigger />
              <span class="text-sm font-medium">Inset sidebar</span>
            </header>
            <div class="p-4 text-sm text-muted-foreground">The sidebar starts collapsed to icons. Use the trigger or Ctrl/Cmd+B to expand it.</div>
          </x-ui::sidebar-inset>
        </x-ui::sidebar-provider>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="relative isolate h-[24rem] w-full overflow-hidden rounded-xl border border-border [&_[data-slot=sidebar-container]]:absolute [&_[data-slot=sidebar-container]]:h-full">
  <x-ui::sidebar-provider :open="false" :persist="false">
    <x-ui::sidebar variant="inset" collapsible="icon">
      <x-ui::sidebar-header>
        <x-ui::sidebar-menu>
          <x-ui::sidebar-menu-item>
            <x-ui::sidebar-menu-button tooltip="Dashboard">
              <x-ui::icon name="home" /><span class="font-semibold">Dashboard</span>
            </x-ui::sidebar-menu-button>
          </x-ui::sidebar-menu-item>
        </x-ui::sidebar-menu>
      </x-ui::sidebar-header>
      <x-ui::sidebar-content>
        <x-ui::sidebar-group>
          <x-ui::sidebar-group-label>Search</x-ui::sidebar-group-label>
          <x-ui::sidebar-group-content>
            <x-ui::sidebar-input placeholder="Search pages..." aria-label="Search pages" />
          </x-ui::sidebar-group-content>
        </x-ui::sidebar-group>
        <x-ui::sidebar-separator />
        <x-ui::sidebar-group>
          <x-ui::sidebar-group-label>Pages</x-ui::sidebar-group-label>
          <x-ui::sidebar-group-content>
            <x-ui::sidebar-menu>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" :active="true" tooltip="Home">
                  <x-ui::icon name="home" /><span>Home</span>
                </x-ui::sidebar-menu-button>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Calendar">
                  <x-ui::icon name="calendar" /><span>Calendar</span>
                </x-ui::sidebar-menu-button>
              </x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-item>
                <x-ui::sidebar-menu-button href="#sidebar-demo" tooltip="Inbox">
                  <x-ui::icon name="mail" /><span>Inbox</span>
                </x-ui::sidebar-menu-button>
                <x-ui::sidebar-menu-badge>3</x-ui::sidebar-menu-badge>
              </x-ui::sidebar-menu-item>
            </x-ui::sidebar-menu>
          </x-ui::sidebar-group-content>
        </x-ui::sidebar-group>
      </x-ui::sidebar-content>
      <x-ui::sidebar-footer>
        <x-ui::sidebar-menu>
          <x-ui::sidebar-menu-item>
            <x-ui::sidebar-menu-button tooltip="Account">
              <x-ui::avatar size="sm"><x-ui::avatar-fallback>AC</x-ui::avatar-fallback></x-ui::avatar>
              <span>Account</span>
            </x-ui::sidebar-menu-button>
          </x-ui::sidebar-menu-item>
        </x-ui::sidebar-menu>
      </x-ui::sidebar-footer>
      <x-ui::sidebar-rail />
    </x-ui::sidebar>
    <x-ui::sidebar-inset>
      <header class="flex h-12 shrink-0 items-center gap-2 border-b border-border px-3">
        <x-ui::sidebar-trigger />
        <span class="text-sm font-medium">Inset sidebar</span>
      </header>
      <div class="p-4 text-sm text-muted-foreground">The sidebar starts collapsed to icons. Use the trigger or Ctrl/Cmd+B to expand it.</div>
    </x-ui::sidebar-inset>
  </x-ui::sidebar-provider>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'sidebar',
  'title' => 'x-ui::sidebar',
  'props' => [
    ['side', 'string', 'left'],
    ['variant', 'string', 'sidebar'],
    ['collapsible', 'string', 'offcanvas'],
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
