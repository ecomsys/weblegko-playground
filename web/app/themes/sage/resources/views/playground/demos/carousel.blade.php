<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Carousel is a light scroll-snap track with previous and next buttons. It is built on native scrolling and CSS scroll snap. It supports horizontal and vertical orientation, slides of different sizes, configurable gaps, mouse, touch, trackpad and keyboard navigation. It has no loop, autoplay, plugins or slide index API.
  </p>

  <x-playground.example
    title="A. Basic horizontal carousel"
    description="The simplest form: Carousel wraps Carousel Content, and Carousel Previous / Carousel Next. Each Carousel Item is a full-width slide by default. Add horizontal padding around the carousel so the buttons outside the track have room."
    note="Prev and next buttons are disabled at the edges. The root is focusable (tabindex=0); arrow keys move between slides, Home and End jump to the start and end.">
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
    title="B. Vertical carousel"
    description="Set orientation=&quot;vertical&quot; to scroll slides up and down. Previous and next buttons move above and below the track and rotate their icons. Add vertical padding so the buttons have room. Slides fill the carousel height."
    note="For vertical mode, set a height on the carousel root (for example h-56 or h-72) and make slide content fill that height. ArrowUp / ArrowDown, Home and End control vertical navigation.">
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
    title="C. Multiple slides per view"
    description="Add a basis class to Carousel Item to show more than one slide at a time. basis-1/2 shows two slides; use responsive classes such as basis-full sm:basis-1/2 to change it by viewport. Carousel Content adds a negative margin and each item adds matching padding for the gap."
    note="Every item gets role=&quot;group&quot; and aria-roledescription=&quot;slide&quot;. You can add aria-label on items if slides need names.">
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
    title="D. Different item sizes"
    description="Slides do not have to be the same size. Set a basis-auto class on Carousel Item and give the item a width (or height in vertical mode). Navigation uses the real position of each slide, so mixed sizes scroll correctly."
    note="When an item class contains a basis- utility, the default basis-full is not applied, so the item sizes to its content.">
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
    title="E. Custom gap"
    description="Gap is configured with the gap prop on Carousel (in Tailwind spacing units, 4 units = 1 rem). The default is 4. The same value drives the negative margin on Carousel Content and the padding on each Carousel Item, so scroll positions stay correct."
    note="Set gap=&quot;0&quot; for no gap, or gap=&quot;8&quot; for a larger gap. Because the gap is one value on the root, all slides share it.">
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
    title="F. Image carousel"
    description="Carousel works with images. Keep a fixed aspect ratio and object-cover so images stay aligned. Navigation scrolls by slide, including the gap."
    note="Images are loaded from a remote placeholder service for the demo.">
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
    title="G. Card carousel"
    description="Carousel Item can hold any component from the library. Carousel does not need to know the inner structure of its slides."
    note="Cards keep their own padding and shadows; the carousel only controls scrolling and snap.">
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
    title="H. Responsive carousel"
    description="Slides per view can change by viewport using responsive basis classes. The carousel does not auto-calculate the number of visible slides; you control it with basis classes."
    note="Resize the browser to see the change. The track never overflows the page horizontally.">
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
    <h2 class="text-base font-semibold tracking-tight text-foreground">What Carousel does not do</h2>
    <p class="text-sm leading-relaxed text-muted-foreground">
      Carousel is intentionally small. It does not provide, and is not planned to provide:
    </p>
    <ul class="list-disc list-inside space-y-1 text-sm text-muted-foreground">
      <li>Infinite looping.</li>
      <li>Autoplay or timers.</li>
      <li>Complex transition effects.</li>
      <li>Drag physics or inertia beyond native scrolling.</li>
      <li>Responsive breakpoint logic beyond CSS classes.</li>
      <li>Plugin system or external slide index API.</li>
    </ul>
    <p class="text-sm leading-relaxed text-muted-foreground">
      If you need a full slider engine, use a dedicated library. Carousel is for native scroll-snap browsing.
    </p>
  </section>

  @include('playground.partials.api', [
    'title' => 'x-ui::carousel',
    'description' => 'scroll-snap carousel with previous and next controls.',
    'props' => [
      ['orientation', 'string', 'horizontal', 'horizontal or vertical. Changes scroll axis, arrow keys and button placement.'],
      ['gap', 'int', '4', 'Gap between slides in Tailwind spacing units (4 = 1 rem). Controls the negative margin on Carousel Content and the padding on each Carousel Item.'],
      ['class', 'string', '—', 'Merged with the root classes; set width and, for vertical, height.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element, including style and data attributes.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Carousel Content plus the Previous and Next buttons.'],
    ],
    'notes' => '<p class=\"font-medium text-foreground\">Subcomponents</p>
      <ul class=\"mt-2 list-disc list-inside space-y-1\">
        <li><code>x-ui::carousel-content</code> — wrapper with an inner scrolling track (<code>data-slot=&quot;carousel-track&quot;</code>) that uses <code>overflow-x-auto</code> (or <code>overflow-y-auto</code>), CSS scroll snap and hidden native scrollbars. Slides sit in the track.</li>
        <li><code>x-ui::carousel-item</code> — slide with <code>role=&quot;group&quot;</code>, <code>aria-roledescription=&quot;slide&quot;</code>, <code>data-slot=&quot;carousel-item&quot;</code>; full width by default. Pass basis utilities (e.g. <code>basis-1/2</code>, <code>basis-auto</code>) on the item to control slides per view or sizes.</li>
        <li><code>x-ui::carousel-previous</code> / <code>x-ui::carousel-next</code> — round icon buttons positioned absolutely outside the track (left / right for horizontal, top / bottom for vertical, rotated icon). They call <code>prev()</code> / <code>next()</code> and are disabled at the corresponding edge, so they are skipped by Tab when unavailable. Each has an <code>sr-only</code> label.</li>
      </ul>
      <p class=\"mt-2\">Behavior and keyboard: previous / next buttons scroll to the next or previous slide start. The track also scrolls by wheel, touch drag, trackpad and scrollbar (scrollbars hidden). The root has <code>role=&quot;region&quot;</code>, <code>aria-roledescription=&quot;carousel&quot;</code>, tabindex=0 and handles ArrowLeft / ArrowRight (horizontal), ArrowUp / ArrowDown (vertical), Home and End when focused.</p>
      <p class=\"mt-2\">Layout requirements: buttons are offset outside the track (<code>-left-12</code> / <code>-right-12</code> horizontally, <code>-top-12</code> / <code>-bottom-12</code> vertically), so reserve padding around the carousel (for example <code>px-12</code> or <code>py-12</code>) or they will overlap neighbouring content or be clipped by an overflow-hidden parent. The carousel does not change its own height; for vertical mode, constrain the carousel height and make slides fill it.</p>
      <p class=\"mt-2\">Gap handling: the gap prop sets a CSS variable on the root. Carousel Content uses it as a negative margin and each Carousel Item uses it as padding. Navigation measures real slide positions, so different sizes and gaps scroll correctly. Changing the gap at runtime requires re-rendering the carousel.</p>
      <p class=\"mt-2\">Limitations: no loop, autoplay, slide counter, active-index state or events. The state is derived from the track scroll position only, so it cannot be driven externally. Previous / next disabled state is recalculated on scroll and when the track resizes. Carousel is inline layout, not a floating panel, and is not portaled; content inside slides is clipped by Carousel Content (the track is the clip).</p>',
  ])
</div>
