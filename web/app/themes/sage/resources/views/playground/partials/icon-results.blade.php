<p class="text-sm text-muted-foreground">
  Showing {{ count($shown) }} of {{ count($matches) }} matches from {{ count($allIcons) }} available icons.
</p>
<div class="grid grid-cols-4 gap-2 sm:grid-cols-6 md:grid-cols-8">
  @foreach ($shown as $iconName)
    <button type="button"
      class="flex flex-col items-center gap-1 rounded-lg border border-border p-2 text-center transition-colors hover:bg-muted/50"
      @click="$store.iconCatalog.select('{{ $iconName }}', $el.querySelector('svg').outerHTML.replace('size-5', 'size-10')); $store.iconCatalog.open($event)">
      <x-ui::icon name="{{ $iconName }}" class="size-5" />
      <span class="w-full truncate text-xs text-muted-foreground">{{ $iconName }}</span>
    </button>
  @endforeach
</div>
