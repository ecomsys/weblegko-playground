@php
    $apiTitle = $title ?? null;
    $apiDescription = $description ?? null;
    $props = $props ?? [];
    $slots = $slots ?? [];
    $events = $events ?? [];
    $notes = $notes ?? null;

    if (isset($demo) && $apiTitle) {
        $api = app(\App\Content\ContentRepository::class)->localizeApi((string) $demo, (string) $apiTitle, [
            'description' => $apiDescription,
            'props' => $props,
            'events' => $events,
            'slots' => $slots,
            'notes' => $notes,
        ]);
        $apiDescription = $api['description'];
        $props = $api['props'];
        $events = $api['events'];
        $slots = $api['slots'];
        $notes = $api['notes'];
    }
@endphp
<section id="api-reference" class="scroll-mt-24 space-y-4">
  <div class="space-y-1">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{{ __('API Reference', 'sage') }}</h2>
    @if ($apiTitle)
      <p class="text-sm leading-relaxed text-muted-foreground">
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">{{ $apiTitle }}</code>
        {{ $apiDescription }}
      </p>
    @endif
  </div>

  @if ($props !== [])
    <div class="space-y-2">
      <h3 class="text-sm font-medium text-foreground">{{ __('Props and attributes', 'sage') }}</h3>
      <div class="overflow-x-auto rounded-xl border border-border">
        <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
          <thead class="bg-muted/50 text-xs text-muted-foreground">
            <tr>
              <th class="px-3 py-2 font-medium">{{ __('Name', 'sage') }}</th>
              <th class="px-3 py-2 font-medium">{{ __('Type', 'sage') }}</th>
              <th class="px-3 py-2 font-medium">{{ __('Default', 'sage') }}</th>
              <th class="px-3 py-2 font-medium">{{ __('Description', 'sage') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($props as $row)
              <tr class="border-t border-border align-top">
                <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">{{ $row[0] }}</td>
                <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">{{ $row[1] }}</td>
                <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">{{ $row[2] ?? '—' }}</td>
                <td class="px-3 py-2 text-muted-foreground">{!! $row[3] ?? '' !!}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  @if ($events !== [])
    <div class="space-y-2">
      <h3 class="text-sm font-medium text-foreground">{{ __('Events', 'sage') }}</h3>
      <div class="overflow-x-auto rounded-xl border border-border">
        <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
          <thead class="bg-muted/50 text-xs text-muted-foreground">
            <tr>
              <th class="px-3 py-2 font-medium">{{ __('Event', 'sage') }}</th>
              <th class="px-3 py-2 font-medium">{{ __('Detail', 'sage') }}</th>
              <th class="px-3 py-2 font-medium">{{ __('Description', 'sage') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($events as $row)
              <tr class="border-t border-border align-top">
                <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">{{ $row[0] }}</td>
                <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">{{ $row[1] ?? '—' }}</td>
                <td class="px-3 py-2 text-muted-foreground">{!! $row[2] ?? '' !!}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  @if ($slots !== [])
    <div class="space-y-2">
      <h3 class="text-sm font-medium text-foreground">{{ __('Slots', 'sage') }}</h3>
      <div class="overflow-x-auto rounded-xl border border-border">
        <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
          <thead class="bg-muted/50 text-xs text-muted-foreground">
            <tr>
              <th class="px-3 py-2 font-medium">{{ __('Slot', 'sage') }}</th>
              <th class="px-3 py-2 font-medium">{{ __('Description', 'sage') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($slots as $row)
              <tr class="border-t border-border align-top">
                <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">{{ $row[0] }}</td>
                <td class="px-3 py-2 text-muted-foreground">{!! $row[1] ?? '' !!}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  @if ($notes)
    <div class="rounded-xl border border-border bg-muted/30 p-4 text-sm leading-relaxed text-muted-foreground">
      {!! $notes !!}
    </div>
  @endif
</section>
