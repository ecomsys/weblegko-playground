@props(['title', 'description' => null, 'id' => null])

@php
    $code = isset($code) ? trim((string) $code) : '';
    $anchor = $id ?: \Illuminate\Support\Str::slug($title);
    $copyLabel = __('Copy', 'sage');
    $copiedLabel = __('Copied', 'sage');
@endphp
<section id="{{ $anchor }}" class="scroll-mt-24 space-y-3">
  <div class="space-y-1">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{{ $title }}</h2>
    @if ($description)
      <p class="text-sm leading-relaxed text-muted-foreground">{!! $description !!}</p>
    @endif
    @isset($note)
      <div class="text-sm leading-relaxed text-muted-foreground">{!! $note !!}</div>
    @endisset
  </div>

  <div x-data="{
      view: 'preview',
      copied: false,
      copyLabel: @js($copyLabel),
      copiedLabel: @js($copiedLabel),
      copyCode() {
        const text = this.$refs.code.textContent;
        const done = () => { this.copied = true; setTimeout(() => { this.copied = false; }, 1500); };
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(done).catch(done);
        } else {
          done();
        }
      }
    }">
    <div class="flex items-center justify-between gap-2">
      <div class="inline-flex rounded-lg bg-muted p-[0.1875rem] text-muted-foreground" role="tablist" aria-label="{{ $title }}">
        <button type="button" role="tab" x-bind:aria-selected="view === 'preview' ? 'true' : 'false'" x-on:click="view = 'preview'"
          class="inline-flex h-6 items-center justify-center rounded-md px-2.5 text-xs font-medium transition-colors"
          x-bind:class="view === 'preview' ? 'bg-background text-foreground shadow-sm' : 'hover:text-foreground'">{{ __('Preview', 'sage') }}</button>
        <button type="button" role="tab" x-bind:aria-selected="view === 'code' ? 'true' : 'false'" x-on:click="view = 'code'"
          class="inline-flex h-6 items-center justify-center rounded-md px-2.5 text-xs font-medium transition-colors"
          x-bind:class="view === 'code' ? 'bg-background text-foreground shadow-sm' : 'hover:text-foreground'">{{ __('Code', 'sage') }}</button>
      </div>
      <button type="button" x-on:click="copyCode()" title="{{ __('Copy Blade code of this example', 'sage') }}"
        class="inline-flex h-7 items-center justify-center gap-1.5 rounded-lg border border-border bg-background px-2.5 text-xs font-medium text-foreground transition-colors hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">
        <x-ui::icon name="copy" class="size-3.5" />
        <span x-text="copied ? copiedLabel : copyLabel">{{ $copyLabel }}</span>
      </button>
    </div>

    <pre x-ref="code" class="hidden" aria-hidden="true">{{ $code }}</pre>

    <div x-show="view === 'preview'" class="mt-2 min-w-0 rounded-xl border border-border/70 bg-background p-4 md:p-5">
      {{ $preview ?? $slot }}
    </div>

    <div x-show="view === 'code'" x-cloak class="mt-2 min-w-0">
      <pre class="max-h-[32rem] overflow-auto rounded-xl border border-border bg-muted/40 p-4 text-xs leading-relaxed"><code>{{ $code }}</code></pre>
    </div>
  </div>
</section>
