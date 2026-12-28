@php
$c = app(\App\Content\ContentRepository::class)->demo('carousel')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="a-basic-horizontal-carousel"
  :title="$c['examples']['a-basic-horizontal-carousel']['title']"
  :description="$c['examples']['a-basic-horizontal-carousel']['description'] ?? null"
  :note="$c['examples']['a-basic-horizontal-carousel']['note'] ?? null"
>
    <x-slot:preview>
      <div class="px-12 pb-4">
        <x-ui::carousel class="w-full max-w-xs">
          <x-ui::carousel-content>
            @foreach (range(1, 5) as $slide)
              <x-ui::carousel-item>
                <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-6">
                  <span class="text-2xl font-semibold">{{ $slide }}</span>
                </div>
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="px-12 pb-4">
  <x-ui::carousel class="w-full max-w-xs">
    <x-ui::carousel-content>
      @foreach (range(1, 5) as $slide)
        <x-ui::carousel-item>
          <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-6">
            <span class="text-2xl font-semibold">{{ $slide }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="b-vertical-carousel"
  :title="$c['examples']['b-vertical-carousel']['title']"
  :description="$c['examples']['b-vertical-carousel']['description'] ?? null"
  :note="$c['examples']['b-vertical-carousel']['note'] ?? null"
>
    <x-slot:preview>
      <div class="py-12">
        <x-ui::carousel orientation="vertical" class="h-56 w-full max-w-xs">
          <x-ui::carousel-content>
            @foreach (range(1, 4) as $slide)
              <x-ui::carousel-item>
                <div class="flex h-full items-center justify-center rounded-lg border border-border bg-muted/40 p-6">
                  <span class="text-2xl font-semibold">{{ $slide }}</span>
                </div>
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="py-12">
  <x-ui::carousel orientation="vertical" class="h-56 w-full max-w-xs">
    <x-ui::carousel-content>
      @foreach (range(1, 4) as $slide)
        <x-ui::carousel-item>
          <div class="flex h-full items-center justify-center rounded-lg border border-border bg-muted/40 p-6">
            <span class="text-2xl font-semibold">{{ $slide }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="c-multiple-slides-per-view"
  :title="$c['examples']['c-multiple-slides-per-view']['title']"
  :description="$c['examples']['c-multiple-slides-per-view']['description'] ?? null"
  :note="$c['examples']['c-multiple-slides-per-view']['note'] ?? null"
>
    <x-slot:preview>
      <div class="px-12 pb-4">
        <x-ui::carousel class="w-full max-w-md">
          <x-ui::carousel-content>
            @foreach (range(1, 6) as $slide)
              <x-ui::carousel-item class="basis-1/2">
                <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
                  <span class="text-xl font-semibold">{{ $slide }}</span>
                </div>
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="px-12 pb-4">
  <x-ui::carousel class="w-full max-w-md">
    <x-ui::carousel-content>
      @foreach (range(1, 6) as $slide)
        <x-ui::carousel-item class="basis-1/2">
          <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
            <span class="text-xl font-semibold">{{ $slide }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="d-different-item-sizes"
  :title="$c['examples']['d-different-item-sizes']['title']"
  :description="$c['examples']['d-different-item-sizes']['description'] ?? null"
  :note="$c['examples']['d-different-item-sizes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="px-12 pb-4">
        <x-ui::carousel class="w-full max-w-2xl">
          <x-ui::carousel-content>
            @foreach (['w-40', 'w-64', 'w-48', 'w-72', 'w-52'] as $width)
              <x-ui::carousel-item class="basis-auto {{ $width }}">
                <div class="flex h-32 items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
                  <span class="text-lg font-semibold">{{ $width }}</span>
                </div>
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="px-12 pb-4">
  <x-ui::carousel class="w-full max-w-2xl">
    <x-ui::carousel-content>
      @foreach (['w-40', 'w-64', 'w-48', 'w-72', 'w-52'] as $width)
        <x-ui::carousel-item class="basis-auto {{ $width }}">
          <div class="flex h-32 items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
            <span class="text-lg font-semibold">{{ $width }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="e-custom-gap"
  :title="$c['examples']['e-custom-gap']['title']"
  :description="$c['examples']['e-custom-gap']['description'] ?? null"
  :note="$c['examples']['e-custom-gap']['note'] ?? null"
>
    <x-slot:preview>
      <div class="space-y-6 px-12 pb-4">
        <div>
          <p class="mb-2 text-xs font-medium text-muted-foreground">gap = 2</p>
          <x-ui::carousel :gap="2" class="w-full max-w-sm">
            <x-ui::carousel-content>
              @foreach (range(1, 4) as $slide)
                <x-ui::carousel-item class="basis-1/2">
                  <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
                    <span class="text-xl font-semibold">{{ $slide }}</span>
                  </div>
                </x-ui::carousel-item>
              @endforeach
            </x-ui::carousel-content>
            <x-ui::carousel-previous />
            <x-ui::carousel-next />
          </x-ui::carousel>
        </div>
        <div>
          <p class="mb-2 text-xs font-medium text-muted-foreground">gap = 8</p>
          <x-ui::carousel :gap="8" class="w-full max-w-sm">
            <x-ui::carousel-content>
              @foreach (range(1, 4) as $slide)
                <x-ui::carousel-item class="basis-1/2">
                  <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
                    <span class="text-xl font-semibold">{{ $slide }}</span>
                  </div>
                </x-ui::carousel-item>
              @endforeach
            </x-ui::carousel-content>
            <x-ui::carousel-previous />
            <x-ui::carousel-next />
          </x-ui::carousel>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="space-y-6 px-12 pb-4">
  <x-ui::carousel :gap="2" class="w-full max-w-sm">
    <x-ui::carousel-content>
      @foreach (range(1, 4) as $slide)
        <x-ui::carousel-item class="basis-1/2">
          <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
            <span class="text-xl font-semibold">{{ $slide }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>

  <x-ui::carousel :gap="8" class="w-full max-w-sm">
    <x-ui::carousel-content>
      @foreach (range(1, 4) as $slide)
        <x-ui::carousel-item class="basis-1/2">
          <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
            <span class="text-xl font-semibold">{{ $slide }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="f-image-carousel"
  :title="$c['examples']['f-image-carousel']['title']"
  :description="$c['examples']['f-image-carousel']['description'] ?? null"
  :note="$c['examples']['f-image-carousel']['note'] ?? null"
>
    <x-slot:preview>
      <div class="px-12 pb-4">
        <x-ui::carousel class="w-full max-w-md">
          <x-ui::carousel-content>
            @foreach (range(1, 5) as $slide)
              <x-ui::carousel-item>
                <img src="https://picsum.photos/seed/weblegko-carousel-{{ $slide }}/800/600" alt="Slide {{ $slide }}" class="aspect-video w-full rounded-lg object-cover" />
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="px-12 pb-4">
  <x-ui::carousel class="w-full max-w-md">
    <x-ui::carousel-content>
      @foreach (range(1, 5) as $slide)
        <x-ui::carousel-item>
          <img src="https://picsum.photos/seed/weblegko-carousel-{{ $slide }}/800/600" alt="Slide {{ $slide }}" class="aspect-video w-full rounded-lg object-cover" />
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="g-card-carousel"
  :title="$c['examples']['g-card-carousel']['title']"
  :description="$c['examples']['g-card-carousel']['description'] ?? null"
  :note="$c['examples']['g-card-carousel']['note'] ?? null"
>
    <x-slot:preview>
      <div class="px-12 pb-4">
        <x-ui::carousel class="w-full max-w-sm">
          <x-ui::carousel-content>
            @foreach (range(1, 4) as $slide)
              <x-ui::carousel-item>
                <x-ui::card class="h-full">
                  <x-ui::card-header>
                    <x-ui::card-title>Card {{ $slide }}</x-ui::card-title>
                    <x-ui::card-description>Slide content inside a card.</x-ui::card-description>
                  </x-ui::card-header>
                  <x-ui::card-content>
                    <p class="text-sm text-muted-foreground">Carousel only scrolls the track; the card layout is independent.</p>
                  </x-ui::card-content>
                </x-ui::card>
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="px-12 pb-4">
  <x-ui::carousel class="w-full max-w-sm">
    <x-ui::carousel-content>
      @foreach (range(1, 4) as $slide)
        <x-ui::carousel-item>
          <x-ui::card class="h-full">
            <x-ui::card-header>
              <x-ui::card-title>Card {{ $slide }}</x-ui::card-title>
              <x-ui::card-description>Slide content inside a card.</x-ui::card-description>
            </x-ui::card-header>
            <x-ui::card-content>
              <p class="text-sm text-muted-foreground">Carousel only scrolls the track; the card layout is independent.</p>
            </x-ui::card-content>
          </x-ui::card>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="h-responsive-carousel"
  :title="$c['examples']['h-responsive-carousel']['title']"
  :description="$c['examples']['h-responsive-carousel']['description'] ?? null"
  :note="$c['examples']['h-responsive-carousel']['note'] ?? null"
>
    <x-slot:preview>
      <div class="px-12 pb-4">
        <x-ui::carousel class="w-full max-w-3xl">
          <x-ui::carousel-content>
            @foreach (range(1, 8) as $slide)
              <x-ui::carousel-item class="basis-full sm:basis-1/2 lg:basis-1/3">
                <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
                  <span class="text-xl font-semibold">{{ $slide }}</span>
                </div>
              </x-ui::carousel-item>
            @endforeach
          </x-ui::carousel-content>
          <x-ui::carousel-previous />
          <x-ui::carousel-next />
        </x-ui::carousel>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="px-12 pb-4">
  <x-ui::carousel class="w-full max-w-3xl">
    <x-ui::carousel-content>
      @foreach (range(1, 8) as $slide)
        <x-ui::carousel-item class="basis-full sm:basis-1/2 lg:basis-1/3">
          <div class="flex aspect-square items-center justify-center rounded-lg border border-border bg-muted/40 p-4">
            <span class="text-xl font-semibold">{{ $slide }}</span>
          </div>
        </x-ui::carousel-item>
      @endforeach
    </x-ui::carousel-content>
    <x-ui::carousel-previous />
    <x-ui::carousel-next />
  </x-ui::carousel>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <section id="not-supported" class="scroll-mt-24 space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{!! $c['prose']['h21'] !!}</h2>
    <p class="text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p2'] !!}</p>
    <ul class="list-disc list-inside space-y-1 text-sm text-muted-foreground">
      <li>{!! $c['prose']['li1'] !!}</li>
      <li>{!! $c['prose']['li2'] !!}</li>
      <li>{!! $c['prose']['li3'] !!}</li>
      <li>{!! $c['prose']['li4'] !!}</li>
      <li>{!! $c['prose']['li5'] !!}</li>
      <li>{!! $c['prose']['li6'] !!}</li>
    </ul>
    <p class="text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p3'] !!}</p>
  </section>

  @include('playground.partials.api', [
  'demo' => 'carousel',
  'title' => 'x-ui::carousel',
  'props' => [
    ['orientation', 'string', 'horizontal'],
    ['gap', 'int', '4'],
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
