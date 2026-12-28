@props(['title' => null, 'code' => null])

@php
  $resolvedTitle = $title ?: __('Code', 'sage');
  $codeText = trim((string) ($code ?? $slot));
  $copyLabel = __('Copy', 'sage');
  $copiedLabel = __('Copied', 'sage');
@endphp

<div
  class="overflow-hidden rounded-xl border border-border bg-muted/40"
  x-data="{
    copied: false,
    copyLabel: @js($copyLabel),
    copiedLabel: @js($copiedLabel),
    copyCode() {
      const text = this.$refs.code ? this.$refs.code.textContent : '';
      const done = () => { this.copied = true; setTimeout(() => { this.copied = false; }, 1500); };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(done);
      } else {
        done();
      }
    }
  }"
>
  <div class="flex items-center justify-between gap-2 border-b border-border bg-muted/30 px-3 py-2">
    <span class="text-xs font-medium text-muted-foreground">{{ $resolvedTitle }}</span>
    <button
      type="button"
      x-on:click="copyCode()"
      class="inline-flex h-7 items-center justify-center gap-1.5 rounded-lg border border-border bg-background px-2.5 text-xs font-medium text-foreground transition-colors hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
      aria-label="{{ __('Copy code', 'sage') }}"
    >
      <x-ui::icon name="copy" class="size-3.5" />
      <span x-text="copied ? copiedLabel : copyLabel">{{ $copyLabel }}</span>
    </button>
  </div>
  <div class="overflow-x-auto">
    <pre class="p-4 text-xs leading-relaxed"><code x-ref="code">{{ $codeText }}</code></pre>
  </div>
</div>
