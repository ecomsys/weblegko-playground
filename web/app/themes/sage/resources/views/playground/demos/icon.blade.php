@php
$c = app(\App\Content\ContentRepository::class)->demo('icon')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  @php
    $iconDir = base_path('vendor/mallardduck/blade-lucide-icons/resources/svg/icons');
    $allIcons = collect(glob($iconDir . '/*.svg'))
        ->map(fn ($file) => pathinfo($file, PATHINFO_FILENAME))
        ->sort()
        ->values()
        ->all();

    $query = trim((string) request()->query('q', ''));
    $preview = trim((string) request()->query('preview', 'activity'));

    if (! in_array($preview, $allIcons, true)) {
        $preview = 'activity';
    }

    if ($query === '') {
        $matches = $allIcons;
    } else {
        $matches = \App\Support\IconSearch::rank($allIcons, $query);
    }

    $limit = 96;
    $shown = array_slice($matches, 0, $limit);
  @endphp

  <x-playground.example
  id="search-the-lucide-catalog"
  :title="$c['examples']['search-the-lucide-catalog']['title']"
  :description="$c['examples']['search-the-lucide-catalog']['description'] ?? null"
  :note="$c['examples']['search-the-lucide-catalog']['note'] ?? null"
>
    <x-slot:preview>
      <div class="space-y-4" x-init="if (!Alpine.store('iconCatalog')) Alpine.store('iconCatalog', { selected: '', selectedSvg: '', copied: false, dialog: null, select(name, svg) { this.selected = name; this.selectedSvg = svg; this.copied = false; }, open(event) { if (this.dialog) Alpine.$data(this.dialog).show(event); }, copy() { var text = '<x-ui::icon name=&quot;' + this.selected + '&quot; />'; if (navigator.clipboard) { navigator.clipboard.writeText(text).then(function () { Alpine.store('iconCatalog').copied = true; setTimeout(function () { Alpine.store('iconCatalog').copied = false; }, 1500); }); } } })">
        <div class="relative max-w-md" x-data="iconCombobox()" @click.outside="open = false">
          <div class="flex gap-2">
            <x-ui::input
              x-model="query"
              @input="onInput()"
              @keydown="onKeydown($event)"
              @focus="if (query.trim() !== '') { open = true; if (suggestions.length === 0 && !loading) fetchSuggestions(); }"
              type="text"
              role="combobox"
              aria-autocomplete="list"
              x-bind:aria-expanded="open ? 'true' : 'false'"
              aria-controls="icon-combobox-list"
              x-bind:aria-activedescendant="activeIndex >= 0 ? 'icon-option-' + activeIndex : null"
              placeholder="Search by icon name, for example arrow, calendar, github"
              class="flex-1"
            />
            <x-ui::button type="button" @click="submit()" x-bind:disabled="query.trim() === ''">Submit</x-ui::button>
            <x-ui::button type="button" variant="outline" @click="clear()" x-show="query.trim() !== ''" x-cloak>Clear</x-ui::button>
          </div>
          <div x-show="open" x-cloak class="absolute left-0 right-0 top-full z-50 mt-1 max-h-60 overflow-auto rounded-md border border-border bg-popover p-1 shadow-md" x-transition>
            <div x-show="loading" class="px-2 py-1.5 text-sm text-muted-foreground">Loading...</div>
            <ul id="icon-combobox-list" role="listbox" x-show="!loading && suggestions.length > 0" class="space-y-0.5">
              <template x-for="(s, i) in suggestions" x-bind:key="s">
                <li role="option"
                  x-bind:id="'icon-option-' + i"
                  x-bind:aria-selected="i === activeIndex ? 'true' : 'false'"
                  @click="select(s)"
                  @mouseenter="activeIndex = i; keyboardActive = false"
                  class="cursor-pointer rounded-sm px-2 py-1.5 text-sm"
                  x-bind:class="i === activeIndex ? 'bg-muted text-foreground' : 'text-popover-foreground'"
                  x-html="highlight(s)"></li>
              </template>
            </ul>
            <div x-show="!loading && suggestions.length === 0 && query.trim() !== ''" class="px-2 py-1.5 text-sm text-muted-foreground">No matches.</div>
          </div>
        </div>

        <div id="icon-results">
          @include('playground.partials.icon-results', ['shown' => $shown, 'matches' => $matches, 'allIcons' => $allIcons])
        </div>

        <x-ui::dialog x-init="$store.iconCatalog.dialog = $el">
          <x-ui::dialog-content class="sm:max-w-lg">
            <x-ui::dialog-header>
              <x-ui::dialog-title x-text="$store.iconCatalog.selected"></x-ui::dialog-title>
              <x-ui::dialog-description>Selected Lucide icon</x-ui::dialog-description>
            </x-ui::dialog-header>
            <div class="flex items-center justify-center rounded-xl border border-border bg-card p-6" x-html="$store.iconCatalog.selectedSvg"></div>
            <p class="text-sm text-muted-foreground">
              <code x-text="'&lt;x-ui::icon name=&quot;' + $store.iconCatalog.selected + '&quot; /&gt;'"></code>
            </p>
            <div class="flex gap-2">
              <x-ui::button size="sm" variant="outline" @click="$store.iconCatalog.copy()">
                <span x-text="$store.iconCatalog.copied ? 'Copied' : 'Copy Blade call'"></span>
              </x-ui::button>
            </div>
          </x-ui::dialog-content>
        </x-ui::dialog>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sizes"
  :title="$c['examples']['sizes']['title']"
  :description="$c['examples']['sizes']['description'] ?? null"
  :note="$c['examples']['sizes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-end gap-4">
        <x-ui::icon name="activity" class="size-3" />
        <x-ui::icon name="activity" class="size-4" />
        <x-ui::icon name="activity" class="size-5" />
        <x-ui::icon name="activity" class="size-6" />
        <x-ui::icon name="activity" class="size-8" />
        <x-ui::icon name="activity" class="size-10" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" class="size-3" />
<x-ui::icon name="activity" class="size-4" />
<x-ui::icon name="activity" class="size-5" />
<x-ui::icon name="activity" class="size-6" />
<x-ui::icon name="activity" class="size-8" />
<x-ui::icon name="activity" class="size-10" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="stroke-width-and-colour"
  :title="$c['examples']['stroke-width-and-colour']['title']"
  :description="$c['examples']['stroke-width-and-colour']['description'] ?? null"
  :note="$c['examples']['stroke-width-and-colour']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-6">
        <x-ui::icon name="activity" class="size-6" stroke-width="1" />
        <x-ui::icon name="activity" class="size-6" stroke-width="1.5" />
        <x-ui::icon name="activity" class="size-6" stroke-width="2" />
        <x-ui::icon name="activity" class="size-6" stroke-width="2.5" />
        <x-ui::icon name="activity" class="size-6 text-primary" />
        <x-ui::icon name="activity" class="size-6 text-destructive" />
        <x-ui::icon name="activity" class="size-6 text-muted-foreground" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" class="size-6" stroke-width="1" />
<x-ui::icon name="activity" class="size-6" stroke-width="1.5" />
<x-ui::icon name="activity" class="size-6" stroke-width="2" />
<x-ui::icon name="activity" class="size-6" stroke-width="2.5" />
<x-ui::icon name="activity" class="size-6 text-primary" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="accessibility"
  :title="$c['examples']['accessibility']['title']"
  :description="$c['examples']['accessibility']['description'] ?? null"
  :note="$c['examples']['accessibility']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-4">
        <x-ui::icon name="info" class="size-5 text-muted-foreground" />
        <x-ui::icon name="alert" class="size-5 text-destructive" aria-label="Warning" />
        <x-ui::icon name="mail" class="size-5" title="Email" />
        <x-ui::icon name="mail" class="size-5" aria-label="Email" title="Send email" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="info" />
<x-ui::icon name="alert" aria-label="Warning" />
<x-ui::icon name="mail" title="Email" />
<x-ui::icon name="mail" aria-label="Email" title="Send email" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="unknown-icon"
  :title="$c['examples']['unknown-icon']['title']"
  :description="$c['examples']['unknown-icon']['description'] ?? null"
  :note="$c['examples']['unknown-icon']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-3">
        <span class="text-sm text-muted-foreground">Result:</span>
        <x-ui::icon name="not-a-real-icon" class="size-5" />
        <span class="text-sm text-muted-foreground">(empty output in production)</span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="not-a-real-icon" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <script>
    window.iconCombobox = function () {
      return {
        query: @json($query),
        open: false,
        loading: false,
        suggestions: [],
        activeIndex: -1,
        keyboardActive: false,
        requestId: 0,
        debounceTimer: null,
        onInput() {
          var q = this.query.trim();
          if (q === '') {
            this.open = false;
            this.suggestions = [];
            this.loading = false;
            this.activeIndex = -1;
            this.keyboardActive = false;
            return;
          }
          this.open = true;
          this.activeIndex = -1;
          this.keyboardActive = false;
          this.loading = true;
          var self = this;
          clearTimeout(this.debounceTimer);
          this.debounceTimer = setTimeout(function () { self.fetchSuggestions(); }, 300);
        },
        async fetchSuggestions() {
          var q = this.query.trim();
          if (q === '') return;
          var id = ++this.requestId;
          try {
            var res = await fetch('/wp-json/weblegko/v1/icons?q=' + encodeURIComponent(q) + '&limit=10');
            var data = await res.json();
            if (id !== this.requestId) return;
            this.suggestions = data.suggestions || [];
            this.loading = false;
          } catch (e) {
            if (id !== this.requestId) return;
            this.suggestions = [];
            this.loading = false;
          }
        },
        async select(name) {
          this.query = name;
          this.open = false;
          this.suggestions = [];
          await this.updateCatalog(name);
        },
        async updateCatalog(q) {
          try {
            var res = await fetch('/wp-json/weblegko/v1/icons?q=' + encodeURIComponent(q) + '&limit=96');
            var data = await res.json();
            var container = document.getElementById('icon-results');
            if (container && data.html) container.innerHTML = data.html;
          } catch (e) {}
        },
        clear() {
          this.query = '';
          this.open = false;
          this.suggestions = [];
          this.updateCatalog('');
        },
        submit() {
          if (this.query.trim() === '') return;
          this.open = false;
          this.keyboardActive = false;
          this.updateCatalog(this.query.trim());
        },
        onKeydown(e) {
          if (!this.open) {
            if (e.key === 'ArrowDown' && this.query.trim() !== '') {
              this.open = true;
              this.fetchSuggestions();
            }
            return;
          }
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            this.keyboardActive = true;
            this.activeIndex = Math.min(this.activeIndex + 1, this.suggestions.length - 1);
            if (this.activeIndex < 0 && this.suggestions.length) this.activeIndex = 0;
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            this.keyboardActive = true;
            this.activeIndex = Math.max(this.activeIndex - 1, 0);
          } else if (e.key === 'Enter') {
            e.preventDefault();
            if (this.keyboardActive && this.activeIndex >= 0 && this.suggestions[this.activeIndex]) {
              this.select(this.suggestions[this.activeIndex]);
            } else if (this.query.trim() !== '') {
              this.submit();
            }
          } else if (e.key === 'Escape') {
            this.open = false;
          }
        },
        highlight(name) {
          var q = this.query.trim().toLowerCase();
          if (!q) return name;
          var idx = name.toLowerCase().indexOf(q);
          if (idx === -1) return name;
          return name.slice(0, idx) + '<mark class="bg-primary/20 rounded px-0.5">' + name.slice(idx, idx + q.length) + '</mark>' + name.slice(idx + q.length);
        }
      };
    };
  </script>

  @include('playground.partials.api', [
  'demo' => 'icon',
  'title' => 'x-ui::icon',
  'props' => [
    ['name', 'string', 'required'],
    ['class', 'string', 'size-4'],
    ['size', 'string|null', 'null'],
    ['stroke-width', 'string|null', 'null'],
    ['aria-label', 'string|null', 'null'],
    ['aria-hidden', 'string|null', 'auto'],
    ['title', 'string|null', 'null'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>
