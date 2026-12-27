@props(['title' => 'Code'])

@php
  $code = trim((string) $slot);
@endphp

<div
  class="overflow-hidden rounded-xl border border-border bg-muted/40"
  x-data="{
    copied: false,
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
    <span class="text-xs font-medium text-muted-foreground">{{ $title }}</span>
    <button
      type="button"
      x-on:click="copyCode()"
      class="inline-flex h-7 items-center justify-center gap-1.5 rounded-lg border border-border bg-background px-2.5 text-xs font-medium text-foreground transition-colors hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
      aria-label="Copy code"
    >
      <x-ui::icon name="copy" class="size-3.5" />
      <span x-text="copied ? 'Copied' : 'Copy'">Copy</span>
    </button>
  </div>
  <div class="overflow-x-auto">
    <pre class="p-4 text-xs leading-relaxed"><code x-ref="code">{{ $code }}</code></pre>
  </div>
</div>
