@php
$c = app(\App\Content\ContentRepository::class)->demo('avatar')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="sizes-and-fallback"
  :title="$c['examples']['sizes-and-fallback']['title']"
  :description="$c['examples']['sizes-and-fallback']['description'] ?? null"
  :note="$c['examples']['sizes-and-fallback']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-4">
        <x-ui::avatar size="sm"><x-ui::avatar-fallback>SM</x-ui::avatar-fallback></x-ui::avatar>
        <x-ui::avatar><x-ui::avatar-fallback>CN</x-ui::avatar-fallback></x-ui::avatar>
        <x-ui::avatar size="lg"><x-ui::avatar-fallback>LG</x-ui::avatar-fallback></x-ui::avatar>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-4">
  <x-ui::avatar size="sm"><x-ui::avatar-fallback>SM</x-ui::avatar-fallback></x-ui::avatar>
  <x-ui::avatar><x-ui::avatar-fallback>CN</x-ui::avatar-fallback></x-ui::avatar>
  <x-ui::avatar size="lg"><x-ui::avatar-fallback>LG</x-ui::avatar-fallback></x-ui::avatar>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="image-with-fallback"
  :title="$c['examples']['image-with-fallback']['title']"
  :description="$c['examples']['image-with-fallback']['description'] ?? null"
  :note="$c['examples']['image-with-fallback']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-4">
        <x-ui::avatar>
          <x-ui::avatar-image src="https://github.com/shadcn.png" alt="shadcn" />
          <x-ui::avatar-fallback>CN</x-ui::avatar-fallback>
        </x-ui::avatar>
        <x-ui::avatar>
          <x-ui::avatar-image src="https://invalid.example/missing.png" alt="Broken" />
          <x-ui::avatar-fallback>AB</x-ui::avatar-fallback>
        </x-ui::avatar>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-4">
  <x-ui::avatar>
    <x-ui::avatar-image src="https://github.com/shadcn.png" alt="shadcn" />
    <x-ui::avatar-fallback>CN</x-ui::avatar-fallback>
  </x-ui::avatar>
  <x-ui::avatar>
    <x-ui::avatar-image src="https://invalid.example/missing.png" alt="Broken" />
    <x-ui::avatar-fallback>AB</x-ui::avatar-fallback>
  </x-ui::avatar>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="in-a-list-or-message"
  :title="$c['examples']['in-a-list-or-message']['title']"
  :description="$c['examples']['in-a-list-or-message']['description'] ?? null"
  :note="$c['examples']['in-a-list-or-message']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-sm space-y-3">
        @foreach ([['WL', 'Weblegko', 'Assistant'], ['ME', 'You', 'Member']] as $row)
          <div class="flex items-center gap-3 rounded-lg border border-border p-3">
            <x-ui::avatar size="sm"><x-ui::avatar-fallback>{{ $row[0] }}</x-ui::avatar-fallback></x-ui::avatar>
            <div class="min-w-0">
              <p class="text-sm font-medium">{{ $row[1] }}</p>
              <p class="text-xs text-muted-foreground">{{ $row[2] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-sm space-y-3">
  @foreach ([['WL', 'Weblegko', 'Assistant'], ['ME', 'You', 'Member']] as $row)
    <div class="flex items-center gap-3 rounded-lg border border-border p-3">
      <x-ui::avatar size="sm"><x-ui::avatar-fallback>{{ $row[0] }}</x-ui::avatar-fallback></x-ui::avatar>
      <div class="min-w-0">
        <p class="text-sm font-medium">{{ $row[1] }}</p>
        <p class="text-xs text-muted-foreground">{{ $row[2] }}</p>
      </div>
    </div>
  @endforeach
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'avatar',
  'title' => 'x-ui::avatar',
  'props' => [
    ['size', 'string', 'default'],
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
