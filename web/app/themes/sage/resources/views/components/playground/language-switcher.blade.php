@php
  $languageSwitcherLinks = app(\App\Routing\PlaygroundRouter::class)->languageSwitcherLinks();
@endphp
<nav aria-label="{{ __('Language', 'sage') }}" data-slot="language-switcher" class="inline-flex items-center rounded-lg border border-border bg-muted/40 p-0.5">
  @foreach ($languageSwitcherLinks as $languageLink)
    <a
      href="{{ $languageLink['url'] }}"
      @if ($languageLink['active']) aria-current="page" @endif
      @class([
        'inline-flex h-8 min-w-8 items-center justify-center rounded-md px-2 text-xs font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background',
        'bg-primary text-primary-foreground shadow-sm' => $languageLink['active'],
        'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! $languageLink['active'],
      ])
      title="{{ $languageLink['label'] }}"
    >{{ $languageLink['short'] }}</a>
  @endforeach
</nav>
