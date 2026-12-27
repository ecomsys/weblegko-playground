@props(['title' => null])

<div {{ $attributes->class(['rounded-xl border border-border bg-muted/30 p-4 text-sm leading-relaxed text-muted-foreground']) }}>
  @if ($title)
    <p class="mb-1 font-medium text-foreground">{{ $title }}</p>
  @endif
  {{ $slot }}
</div>
