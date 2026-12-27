<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Aspect Ratio keeps a box at a fixed width-to-height ratio while its width changes. Use it for images, videos, maps and media placeholders so the layout does not jump while content loads. The ratio prop accepts any CSS aspect-ratio value such as 16/9, 4/3 or 1/1.
  </p>

  <x-playground.example
    title="16 by 9 media placeholder"
    description="Set ratio=&quot;16/9&quot; on Aspect Ratio and give it a width limit. The child fills the box; put overflow-hidden and rounded corners on the wrapper or on Aspect Ratio when you show media."
    note="The ratio is applied as an inline aspect-ratio style. The root is relative and w-full, so the parent controls the width.">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg bg-muted">
          <div class="flex size-full items-center justify-center text-sm text-muted-foreground">16 / 9</div>
        </x-ui::aspect-ratio>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md">
  <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg bg-muted">
    <div class="flex size-full items-center justify-center text-sm text-muted-foreground">16 / 9</div>
  </x-ui::aspect-ratio>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Square and 4 by 3 variants"
    description="Use different ratios for avatars, thumbnails or preview cards. Children can fill the box with size-full or w-full h-full; an image needs object-cover so it is not stretched."
    note="Aspect Ratio does not crop content by itself. Use overflow-hidden and object-cover on the media when the image has a different ratio.">
    <x-slot:preview>
      <div class="grid w-full max-w-md gap-4 sm:grid-cols-2">
        <div class="space-y-2">
          <x-ui::aspect-ratio ratio="1/1" class="overflow-hidden rounded-lg border border-border bg-muted">
            <div class="flex size-full items-center justify-center text-sm text-muted-foreground">1 / 1</div>
          </x-ui::aspect-ratio>
          <p class="text-xs text-muted-foreground">Square avatar or thumbnail</p>
        </div>
        <div class="space-y-2">
          <x-ui::aspect-ratio ratio="4/3" class="overflow-hidden rounded-lg border border-border bg-muted">
            <div class="flex size-full items-center justify-center text-sm text-muted-foreground">4 / 3</div>
          </x-ui::aspect-ratio>
          <p class="text-xs text-muted-foreground">Photo preview</p>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-md gap-4 sm:grid-cols-2">
  <div class="space-y-2">
    <x-ui::aspect-ratio ratio="1/1" class="overflow-hidden rounded-lg border border-border bg-muted">
      <div class="flex size-full items-center justify-center text-sm text-muted-foreground">1 / 1</div>
    </x-ui::aspect-ratio>
    <p class="text-xs text-muted-foreground">Square avatar or thumbnail</p>
  </div>
  <div class="space-y-2">
    <x-ui::aspect-ratio ratio="4/3" class="overflow-hidden rounded-lg border border-border bg-muted">
      <div class="flex size-full items-center justify-center text-sm text-muted-foreground">4 / 3</div>
    </x-ui::aspect-ratio>
    <p class="text-xs text-muted-foreground">Photo preview</p>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Video embed"
    description="Wrap an iframe in Aspect Ratio with ratio=&quot;16/9&quot; to keep a responsive video player. Give the iframe size-full, border-0 and rounded corners on the wrapper."
    note="The iframe is a real element with title for accessibility. In production, load third-party embeds only after consent if your privacy policy requires it.">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg border border-border bg-muted">
          <div class="flex size-full flex-col items-center justify-center gap-1 text-sm text-muted-foreground">
            <x-ui::icon name="box" class="size-6" />
            <span>Video embed area</span>
            <span class="text-xs">16 / 9</span>
          </div>
        </x-ui::aspect-ratio>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md">
  <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg border border-border bg-muted">
    <div class="flex size-full flex-col items-center justify-center gap-1 text-sm text-muted-foreground">
      <x-ui::icon name="box" class="size-6" />
      <span>Video embed area</span>
      <span class="text-xs">16 / 9</span>
    </div>
  </x-ui::aspect-ratio>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::aspect-ratio',
    'description' => 'constrains its child to a fixed width-to-height ratio.',
    'props' => [
      ['ratio', 'string', "16/9", "Any CSS aspect-ratio value, for example 16/9, 4/3, 1/1 or 21/9."],
      ['class', 'string', '—', 'Merged with the root classes; add overflow-hidden and rounded-* for media.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Content that should keep the ratio; it should fill the box (size-full).'],
    ],
    'notes' => '<p>The root is a relative full-width <code>div</code> with <code>data-slot=&quot;aspect-ratio&quot;</code> and an inline <code>style=&quot;aspect-ratio: …&quot;</code>. There is no JavaScript, no state, no events and no roles. The ratio is applied directly, so custom values work without configuration.</p>
      <p class="mt-2">Children: use <code>size-full</code> for a fill layer, or <code>absolute inset-0</code> for overlays. Images and videos need <code>object-cover</code> (or <code>contain</code>) to avoid distortion. For images, <code>overflow-hidden</code> and <code>rounded-*</code> are usually set on Aspect Ratio.</p>
      <p class="mt-2">Limitations: relies on the CSS <code>aspect-ratio</code> property (all current browsers). It does not crop, lazy-load or reserve space for absent media; a child taller than the ratio overflows unless the root or child clips it. It never takes focus and is not a landmark.</p>',
  ])
</div>
