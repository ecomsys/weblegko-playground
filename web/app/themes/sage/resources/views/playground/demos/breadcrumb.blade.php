@php
$c = app(\App\Content\ContentRepository::class)->demo('breadcrumb')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-breadcrumb"
  :title="$c['examples']['basic-breadcrumb']['title']"
  :description="$c['examples']['basic-breadcrumb']['description'] ?? null"
  :note="$c['examples']['basic-breadcrumb']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::breadcrumb>
        <x-ui::breadcrumb-list>
          <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
          <x-ui::breadcrumb-separator />
          <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Components</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
          <x-ui::breadcrumb-separator />
          <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
          <x-ui::breadcrumb-separator />
          <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
        </x-ui::breadcrumb-list>
      </x-ui::breadcrumb>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::breadcrumb>
  <x-ui::breadcrumb-list>
    <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
    <x-ui::breadcrumb-separator />
    <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Components</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
    <x-ui::breadcrumb-separator />
    <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
    <x-ui::breadcrumb-separator />
    <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
  </x-ui::breadcrumb-list>
</x-ui::breadcrumb>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="icons-and-custom-separators"
  :title="$c['examples']['icons-and-custom-separators']['title']"
  :description="$c['examples']['icons-and-custom-separators']['description'] ?? null"
  :note="$c['examples']['icons-and-custom-separators']['note'] ?? null"
>
    <x-slot:preview>
      <div class="space-y-5">
        <x-ui::breadcrumb>
          <x-ui::breadcrumb-list>
            <x-ui::breadcrumb-item>
              <x-ui::breadcrumb-link href="#" class="inline-flex items-center gap-1.5">
                <x-ui::icon name="home" class="size-3.5" />
                <span>Home</span>
              </x-ui::breadcrumb-link>
            </x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Docs</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
          </x-ui::breadcrumb-list>
        </x-ui::breadcrumb>
        <x-ui::breadcrumb>
          <x-ui::breadcrumb-list>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Workspace</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Settings</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Members</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
          </x-ui::breadcrumb-list>
        </x-ui::breadcrumb>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="space-y-5">
  <x-ui::breadcrumb>
    <x-ui::breadcrumb-list>
      <x-ui::breadcrumb-item>
        <x-ui::breadcrumb-link href="#" class="inline-flex items-center gap-1.5">
          <x-ui::icon name="home" class="size-3.5" />
          <span>Home</span>
        </x-ui::breadcrumb-link>
      </x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Docs</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
    </x-ui::breadcrumb-list>
  </x-ui::breadcrumb>
  <x-ui::breadcrumb>
    <x-ui::breadcrumb-list>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Workspace</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Settings</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Members</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
    </x-ui::breadcrumb-list>
  </x-ui::breadcrumb>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="long-path-and-collapsing"
  :title="$c['examples']['long-path-and-collapsing']['title']"
  :description="$c['examples']['long-path-and-collapsing']['description'] ?? null"
  :note="$c['examples']['long-path-and-collapsing']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-md">
        <x-ui::breadcrumb>
          <x-ui::breadcrumb-list>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Projects</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Website redesign</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Checkout flow</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
          </x-ui::breadcrumb-list>
        </x-ui::breadcrumb>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-md">
  <x-ui::breadcrumb>
    <x-ui::breadcrumb-list>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Projects</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Website redesign</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Checkout flow</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
    </x-ui::breadcrumb-list>
  </x-ui::breadcrumb>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'breadcrumb',
  'title' => 'x-ui::breadcrumb',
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
