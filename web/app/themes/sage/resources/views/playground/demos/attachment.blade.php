@php
$c = app(\App\Content\ContentRepository::class)->demo('attachment')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-attachment"
  :title="$c['examples']['basic-attachment']['title']"
  :description="$c['examples']['basic-attachment']['description'] ?? null"
  :note="$c['examples']['basic-attachment']['note'] ?? null"
>
    <x-slot:preview>
<div class="max-w-xl">
  <x-ui::attachment>
    <x-ui::attachment-media>
      <x-ui::icon name="file-text" />
    </x-ui::attachment-media>
    <x-ui::attachment-content>
      <x-ui::attachment-title>sales-dashboard.pdf</x-ui::attachment-title>
      <x-ui::attachment-description>PDF · 2.4 MB</x-ui::attachment-description>
    </x-ui::attachment-content>
  </x-ui::attachment>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-xl">
  <x-ui::attachment>
    <x-ui::attachment-media>
      <x-ui::icon name="file-text" />
    </x-ui::attachment-media>
    <x-ui::attachment-content>
      <x-ui::attachment-title>sales-dashboard.pdf</x-ui::attachment-title>
      <x-ui::attachment-description>PDF · 2.4 MB</x-ui::attachment-description>
    </x-ui::attachment-content>
  </x-ui::attachment>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="states-and-sizes"
  :title="$c['examples']['states-and-sizes']['title']"
  :description="$c['examples']['states-and-sizes']['description'] ?? null"
  :note="$c['examples']['states-and-sizes']['note'] ?? null"
>
    <x-slot:preview>
@php
  $states = [
      ['state' => 'idle', 'title' => 'selected-file.pdf', 'description' => 'Ready to upload'],
      ['state' => 'uploading', 'title' => 'design-system.zip', 'description' => 'Uploading · 64%'],
      ['state' => 'processing', 'title' => 'market-research.pdf', 'description' => 'Processing document'],
      ['state' => 'error', 'title' => 'financial-model.xlsx', 'description' => 'Upload failed. Try again.'],
      ['state' => 'done', 'title' => 'uploaded-report.pdf', 'description' => 'Uploaded · 1.8 MB'],
  ];
@endphp
<div class="flex max-w-2xl flex-col gap-6">
  <div class="flex flex-wrap gap-3">
    @foreach ($states as $item)
      <x-ui::attachment :state="$item['state']">
        <x-ui::attachment-media>
          @if ($item['state'] === 'uploading' || $item['state'] === 'processing')
            <x-ui::spinner />
          @else
            <x-ui::icon name="file-text" />
          @endif
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>{{ $item['title'] }}</x-ui::attachment-title>
          <x-ui::attachment-description>{{ $item['description'] }}</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </div>

  <div class="flex flex-wrap items-center gap-3">
    <x-ui::attachment>
      <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
      <x-ui::attachment-content>
        <x-ui::attachment-title>Default</x-ui::attachment-title>
        <x-ui::attachment-description>PDF · 2.4 MB</x-ui::attachment-description>
      </x-ui::attachment-content>
    </x-ui::attachment>
    <x-ui::attachment size="sm">
      <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
      <x-ui::attachment-content>
        <x-ui::attachment-title>Small</x-ui::attachment-title>
        <x-ui::attachment-description>PDF · 2.4 MB</x-ui::attachment-description>
      </x-ui::attachment-content>
    </x-ui::attachment>
    <x-ui::attachment size="xs">
      <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
      <x-ui::attachment-content>
        <x-ui::attachment-title>Extra small</x-ui::attachment-title>
      </x-ui::attachment-content>
    </x-ui::attachment>
  </div>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
@php
  $states = [
      ['state' => 'idle', 'title' => 'selected-file.pdf', 'description' => 'Ready to upload'],
      ['state' => 'uploading', 'title' => 'design-system.zip', 'description' => 'Uploading · 64%'],
      ['state' => 'processing', 'title' => 'market-research.pdf', 'description' => 'Processing document'],
      ['state' => 'error', 'title' => 'financial-model.xlsx', 'description' => 'Upload failed. Try again.'],
      ['state' => 'done', 'title' => 'uploaded-report.pdf', 'description' => 'Uploaded · 1.8 MB'],
  ];
@endphp
<div class="flex max-w-2xl flex-col gap-6">
  <div class="flex flex-wrap gap-3">
    @foreach ($states as $item)
      <x-ui::attachment :state="$item['state']">
        <x-ui::attachment-media>
          @if ($item['state'] === 'uploading' || $item['state'] === 'processing')
            <x-ui::spinner />
          @else
            <x-ui::icon name="file-text" />
          @endif
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>{{ $item['title'] }}</x-ui::attachment-title>
          <x-ui::attachment-description>{{ $item['description'] }}</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </div>

  <div class="flex flex-wrap items-center gap-3">
    <x-ui::attachment>
      <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
      <x-ui::attachment-content>
        <x-ui::attachment-title>Default</x-ui::attachment-title>
        <x-ui::attachment-description>PDF · 2.4 MB</x-ui::attachment-description>
      </x-ui::attachment-content>
    </x-ui::attachment>
    <x-ui::attachment size="sm">
      <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
      <x-ui::attachment-content>
        <x-ui::attachment-title>Small</x-ui::attachment-title>
        <x-ui::attachment-description>PDF · 2.4 MB</x-ui::attachment-description>
      </x-ui::attachment-content>
    </x-ui::attachment>
    <x-ui::attachment size="xs">
      <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
      <x-ui::attachment-content>
        <x-ui::attachment-title>Extra small</x-ui::attachment-title>
      </x-ui::attachment-content>
    </x-ui::attachment>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="interactive-upload"
  :title="$c['examples']['interactive-upload']['title']"
  :description="$c['examples']['interactive-upload']['description'] ?? null"
  :note="$c['examples']['interactive-upload']['note'] ?? null"
>
    <x-slot:preview>
<div x-data="{
  files: [],
  nextId: 1,
  accept: '.pdf,.png,.jpg,.jpeg,.zip,.csv,.txt,.ts,.tsx',
  addFiles(event) {
    const selected = Array.from(event.target.files || []);
    if (!selected.length) return;
    for (const file of selected) {
      this.files.push({
        id: this.nextId++,
        name: file.name,
        size: this.formatSize(file.size),
        kind: this.kindFor(file),
        type: this.typeFor(file),
        state: 'done'
      });
    }
    event.target.value = '';
  },
  remove(id) {
    this.files = this.files.filter(file => file.id !== id);
  },
  formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  },
  typeFor(file) {
    const extension = file.name.split('.').pop().toLowerCase();
    const types = { pdf: 'PDF', png: 'PNG', jpg: 'JPG', jpeg: 'JPG', zip: 'ZIP', csv: 'CSV', txt: 'TXT', ts: 'TS', tsx: 'TSX' };
    if (types[extension]) return types[extension] + ' · ' + this.formatSize(file.size);
    return (file.type || 'File').split('/').pop().toUpperCase() + ' · ' + this.formatSize(file.size);
  },
  kindFor(file) {
    const extension = file.name.split('.').pop().toLowerCase();
    if (['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'].includes(extension)) return 'image';
    if (['zip', 'tar', 'gz', '7z', 'rar'].includes(extension)) return 'archive';
    if (['csv', 'xls', 'xlsx'].includes(extension)) return 'spreadsheet';
    if (['js', 'ts', 'tsx', 'jsx', 'php', 'json', 'html', 'css'].includes(extension)) return 'code';
    return 'document';
  }
}" class="space-y-4">
  <div class="flex flex-wrap items-center gap-3">
    <input type="file" multiple x-bind:accept="accept" x-ref="fileInput" @change="addFiles($event)" class="sr-only">
    <x-ui::button type="button" variant="outline" @click="$refs.fileInput.click()">
      <x-ui::icon name="upload" />
      Add files
    </x-ui::button>
    <p class="text-sm text-muted-foreground" x-text="files.length ? files.length + ' selected' : 'No files selected'"></p>
  </div>

  <x-ui::attachment-group>
    <template x-for="file in files" :key="file.id">
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="image" x-show="file.kind === 'image'" x-cloak />
          <x-ui::icon name="archive" x-show="file.kind === 'archive'" x-cloak />
          <x-ui::icon name="file-spreadsheet" x-show="file.kind === 'spreadsheet'" x-cloak />
          <x-ui::icon name="file-code" x-show="file.kind === 'code'" x-cloak />
          <x-ui::icon name="file-text" x-show="file.kind === 'document'" x-cloak />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
          <x-ui::attachment-description x-text="file.type"></x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" x-bind:aria-label="'Remove ' + file.name" @click="remove(file.id)">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </template>
  </x-ui::attachment-group>

  <p class="text-sm text-muted-foreground" x-show="!files.length" x-cloak>
    Choose one or more files to see the list update.
  </p>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{
  files: [],
  nextId: 1,
  accept: '.pdf,.png,.jpg,.jpeg,.zip,.csv,.txt,.ts,.tsx',
  addFiles(event) {
    const selected = Array.from(event.target.files || []);
    if (!selected.length) return;
    for (const file of selected) {
      this.files.push({
        id: this.nextId++,
        name: file.name,
        size: this.formatSize(file.size),
        kind: this.kindFor(file),
        type: this.typeFor(file),
        state: 'done'
      });
    }
    event.target.value = '';
  },
  remove(id) {
    this.files = this.files.filter(file => file.id !== id);
  },
  formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  },
  typeFor(file) {
    const extension = file.name.split('.').pop().toLowerCase();
    const types = { pdf: 'PDF', png: 'PNG', jpg: 'JPG', jpeg: 'JPG', zip: 'ZIP', csv: 'CSV', txt: 'TXT', ts: 'TS', tsx: 'TSX' };
    if (types[extension]) return types[extension] + ' · ' + this.formatSize(file.size);
    return (file.type || 'File').split('/').pop().toUpperCase() + ' · ' + this.formatSize(file.size);
  },
  kindFor(file) {
    const extension = file.name.split('.').pop().toLowerCase();
    if (['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'].includes(extension)) return 'image';
    if (['zip', 'tar', 'gz', '7z', 'rar'].includes(extension)) return 'archive';
    if (['csv', 'xls', 'xlsx'].includes(extension)) return 'spreadsheet';
    if (['js', 'ts', 'tsx', 'jsx', 'php', 'json', 'html', 'css'].includes(extension)) return 'code';
    return 'document';
  }
}" class="space-y-4">
  <div class="flex flex-wrap items-center gap-3">
    <input type="file" multiple x-bind:accept="accept" x-ref="fileInput" @change="addFiles($event)" class="sr-only">
    <x-ui::button type="button" variant="outline" @click="$refs.fileInput.click()">
      <x-ui::icon name="upload" />
      Add files
    </x-ui::button>
    <p class="text-sm text-muted-foreground" x-text="files.length ? files.length + ' selected' : 'No files selected'"></p>
  </div>

  <x-ui::attachment-group>
    <template x-for="file in files" :key="file.id">
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="image" x-show="file.kind === 'image'" x-cloak />
          <x-ui::icon name="archive" x-show="file.kind === 'archive'" x-cloak />
          <x-ui::icon name="file-spreadsheet" x-show="file.kind === 'spreadsheet'" x-cloak />
          <x-ui::icon name="file-code" x-show="file.kind === 'code'" x-cloak />
          <x-ui::icon name="file-text" x-show="file.kind === 'document'" x-cloak />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
          <x-ui::attachment-description x-text="file.type"></x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" x-bind:aria-label="'Remove ' + file.name" @click="remove(file.id)">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </template>
  </x-ui::attachment-group>

  <p class="text-sm text-muted-foreground" x-show="!files.length" x-cloak>
    Choose one or more files to see the list update.
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="file-types"
  :title="$c['examples']['file-types']['title']"
  :description="$c['examples']['file-types']['description'] ?? null"
  :note="$c['examples']['file-types']['note'] ?? null"
>
    <x-slot:preview>
@php
  $files = [
      ['report.pdf', 'PDF · 1.2 MB', 'file-text'],
      ['cover.png', 'PNG · 820 KB', 'image'],
      ['archive.zip', 'ZIP · 14.0 MB', 'archive'],
      ['budget.csv', 'CSV · 18 KB', 'file-spreadsheet'],
      ['index.tsx', 'TSX · 12 KB', 'file-code'],
  ];
@endphp
<div class="flex max-w-2xl flex-col gap-6">
  <div class="flex flex-wrap gap-3">
    @foreach ($files as $file)
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon :name="$file[2]" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>{{ $file[0] }}</x-ui::attachment-title>
          <x-ui::attachment-description>{{ $file[1] }}</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </div>

  <x-ui::attachment orientation="vertical">
    <x-ui::attachment-media variant="image">
      <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Crect width='160' height='160' fill='%23cbd5e1'/%3E%3Ctext x='80' y='88' font-family='sans-serif' font-size='16' text-anchor='middle' fill='%236b7280'%3EIMG%3C/text%3E%3C/svg%3E" alt="Workspace preview">
    </x-ui::attachment-media>
    <x-ui::attachment-content>
      <x-ui::attachment-title>workspace.png</x-ui::attachment-title>
      <x-ui::attachment-description>PNG · 820 KB</x-ui::attachment-description>
    </x-ui::attachment-content>
    <x-ui::attachment-actions>
      <x-ui::attachment-action aria-label="Remove workspace.png">
        <x-ui::icon name="x" />
      </x-ui::attachment-action>
    </x-ui::attachment-actions>
  </x-ui::attachment>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
@php
  $files = [
      ['report.pdf', 'PDF · 1.2 MB', 'file-text'],
      ['cover.png', 'PNG · 820 KB', 'image'],
      ['archive.zip', 'ZIP · 14.0 MB', 'archive'],
      ['budget.csv', 'CSV · 18 KB', 'file-spreadsheet'],
      ['index.tsx', 'TSX · 12 KB', 'file-code'],
  ];
@endphp
<div class="flex max-w-2xl flex-col gap-6">
  <div class="flex flex-wrap gap-3">
    @foreach ($files as $file)
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon :name="$file[2]" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>{{ $file[0] }}</x-ui::attachment-title>
          <x-ui::attachment-description>{{ $file[1] }}</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </div>

  <x-ui::attachment orientation="vertical">
    <x-ui::attachment-media variant="image">
      <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Crect width='160' height='160' fill='%23cbd5e1'/%3E%3Ctext x='80' y='88' font-family='sans-serif' font-size='16' text-anchor='middle' fill='%236b7280'%3EIMG%3C/text%3E%3C/svg%3E" alt="Workspace preview">
    </x-ui::attachment-media>
    <x-ui::attachment-content>
      <x-ui::attachment-title>workspace.png</x-ui::attachment-title>
      <x-ui::attachment-description>PNG · 820 KB</x-ui::attachment-description>
    </x-ui::attachment-content>
    <x-ui::attachment-actions>
      <x-ui::attachment-action aria-label="Remove workspace.png">
        <x-ui::icon name="x" />
      </x-ui::attachment-action>
    </x-ui::attachment-actions>
  </x-ui::attachment>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="attachment-group"
  :title="$c['examples']['attachment-group']['title']"
  :description="$c['examples']['attachment-group']['description'] ?? null"
  :note="$c['examples']['attachment-group']['note'] ?? null"
>
    <x-slot:preview>
<div class="max-w-2xl">
  <x-ui::attachment-group>
    @foreach ([['briefing-notes.pdf', 'PDF · 1.4 MB', 'file-text'], ['workspace.png', 'PNG · 820 KB', 'image'], ['customers.csv', 'CSV · 18 KB', 'file-spreadsheet'], ['renderer.tsx', 'TSX · 12 KB', 'file-code']] as $file)
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon :name="$file[2]" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>{{ $file[0] }}</x-ui::attachment-title>
          <x-ui::attachment-description>{{ $file[1] }}</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </x-ui::attachment-group>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::attachment-group>
    @foreach ([['briefing-notes.pdf', 'PDF · 1.4 MB', 'file-text'], ['workspace.png', 'PNG · 820 KB', 'image'], ['customers.csv', 'CSV · 18 KB', 'file-spreadsheet'], ['renderer.tsx', 'TSX · 12 KB', 'file-code']] as $file)
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon :name="$file[2]" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>{{ $file[0] }}</x-ui::attachment-title>
          <x-ui::attachment-description>{{ $file[1] }}</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </x-ui::attachment-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="attachment-group-long-list"
  :title="$c['examples']['attachment-group-long-list']['title']"
  :description="$c['examples']['attachment-group-long-list']['description'] ?? null"
  :note="$c['examples']['attachment-group-long-list']['note'] ?? null"
>
    <x-slot:preview>
<div class="max-w-2xl">
  <p class="mb-2 text-xs text-muted-foreground">Drag the strip left or right.</p>
  <x-ui::attachment-group>
    @foreach (range(1, 14) as $i)
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="file-text" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>document-{{ $i }}.pdf</x-ui::attachment-title>
          <x-ui::attachment-description>PDF · {{ $i }}.2 MB</x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" aria-label="Remove document-{{ $i }}.pdf">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    @endforeach
  </x-ui::attachment-group>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-2xl">
  <x-ui::attachment-group>
    @foreach (range(1, 14) as $i)
      <x-ui::attachment>
        <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>document-{{ $i }}.pdf</x-ui::attachment-title>
          <x-ui::attachment-description>PDF · {{ $i }}.2 MB</x-ui::attachment-description>
        </x-ui::attachment-content>
      </x-ui::attachment>
    @endforeach
  </x-ui::attachment-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="actions-and-trigger"
  :title="$c['examples']['actions-and-trigger']['title']"
  :description="$c['examples']['actions-and-trigger']['description'] ?? null"
  :note="$c['examples']['actions-and-trigger']['note'] ?? null"
>
    <x-slot:preview>
<div class="flex max-w-2xl flex-col gap-6">
  <div x-data="{ removed: false }" class="space-y-3">
    <div x-show="!removed">
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="file-text" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>research-summary.pdf</x-ui::attachment-title>
          <x-ui::attachment-description>Open preview</x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action href="#preview" aria-label="Open preview">
            <x-ui::icon name="eye" />
          </x-ui::attachment-action>
          <x-ui::attachment-action href="#download" aria-label="Download file">
            <x-ui::icon name="download" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Remove research-summary.pdf" @click="removed = true">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
        <x-ui::attachment-trigger href="#preview" aria-label="Preview research-summary.pdf">Preview research-summary.pdf</x-ui::attachment-trigger>
      </x-ui::attachment>
    </div>
    <p class="text-sm text-muted-foreground" x-show="removed" x-cloak>
      The parent component removed the attachment from its own state.
    </p>
  </div>

  <x-ui::attachment>
    <x-ui::attachment-media>
      <x-ui::icon name="circle-alert" />
    </x-ui::attachment-media>
    <x-ui::attachment-content>
      <x-ui::attachment-title>failed-upload.zip</x-ui::attachment-title>
      <x-ui::attachment-description>Upload failed. Retry or remove it.</x-ui::attachment-description>
    </x-ui::attachment-content>
    <x-ui::attachment-actions>
      <x-ui::attachment-action type="button" aria-label="Retry failed-upload.zip">
        <x-ui::icon name="upload" />
      </x-ui::attachment-action>
      <x-ui::attachment-action type="button" aria-label="Remove failed-upload.zip">
        <x-ui::icon name="trash-2" />
      </x-ui::attachment-action>
    </x-ui::attachment-actions>
  </x-ui::attachment>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex max-w-2xl flex-col gap-6">
  <div x-data="{ removed: false }" class="space-y-3">
    <div x-show="!removed">
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="file-text" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>research-summary.pdf</x-ui::attachment-title>
          <x-ui::attachment-description>Open preview</x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action href="#preview" aria-label="Open preview">
            <x-ui::icon name="eye" />
          </x-ui::attachment-action>
          <x-ui::attachment-action href="#download" aria-label="Download file">
            <x-ui::icon name="download" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Remove research-summary.pdf" @click="removed = true">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
        <x-ui::attachment-trigger href="#preview" aria-label="Preview research-summary.pdf">Preview research-summary.pdf</x-ui::attachment-trigger>
      </x-ui::attachment>
    </div>
    <p class="text-sm text-muted-foreground" x-show="removed" x-cloak>
      The parent component removed the attachment from its own state.
    </p>
  </div>

  <x-ui::attachment>
    <x-ui::attachment-media>
      <x-ui::icon name="circle-alert" />
    </x-ui::attachment-media>
    <x-ui::attachment-content>
      <x-ui::attachment-title>failed-upload.zip</x-ui::attachment-title>
      <x-ui::attachment-description>Upload failed. Retry or remove it.</x-ui::attachment-description>
    </x-ui::attachment-content>
    <x-ui::attachment-actions>
      <x-ui::attachment-action type="button" aria-label="Retry failed-upload.zip">
        <x-ui::icon name="upload" />
      </x-ui::attachment-action>
      <x-ui::attachment-action type="button" aria-label="Remove failed-upload.zip">
        <x-ui::icon name="trash-2" />
      </x-ui::attachment-action>
    </x-ui::attachment-actions>
  </x-ui::attachment>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <section class="space-y-4 rounded-2xl border border-border bg-card p-5">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{!! $c['prose']['h21'] !!}</h2>
    <div class="space-y-3 text-sm leading-relaxed text-muted-foreground">
      <p>{!! $c['prose']['p2'] !!}</p>
      <p>{!! $c['prose']['p3'] !!}</p>
      <p>{!! $c['prose']['p4'] !!}</p>
      <p>{!! $c['prose']['p5'] !!}</p>
      <p>{!! $c['prose']['p6'] !!}</p>
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">{!! $c['prose']['h31'] !!}</h3>
      <pre class="overflow-auto rounded-xl border border-border bg-muted/40 p-4 text-xs leading-relaxed"><code>@verbatim
<x-ui::attachment>
  <x-ui::attachment-media>
    <x-ui::icon name="file-text" />
  </x-ui::attachment-media>
  <x-ui::attachment-content>
    <x-ui::attachment-title>report.pdf</x-ui::attachment-title>
    <x-ui::attachment-description>PDF · 1.2 MB</x-ui::attachment-description>
  </x-ui::attachment-content>
</x-ui::attachment>
@endverbatim</code></pre>
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">{!! $c['prose']['h32'] !!}</h3>
      <pre class="overflow-auto rounded-xl border border-border bg-muted/40 p-4 text-xs leading-relaxed"><code>@verbatim
<div x-data="{ files: [], nextId: 1 }">
  <input type="file" multiple x-ref="input" @change="files.push(...Array.from($event.target.files).map(file => ({ id: nextId++, name: file.name }))); $event.target.value = ''" class="sr-only">
  <x-ui::button type="button" @click="$refs.input.click()">Add files</x-ui::button>

  <x-ui::attachment-group>
    <template x-for="file in files" :key="file.id">
      <x-ui::attachment>
        <x-ui::attachment-media><x-ui::icon name="file-text" /></x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" @click="files = files.filter(item => item.id !== file.id)">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </template>
  </x-ui::attachment-group>
</div>
@endverbatim</code></pre>
    </div>
  </section>

  @include('playground.partials.api', [
  'demo' => 'attachment',
  'title' => 'x-ui::attachment',
  'props' => [
    ['state', 'string', 'done'],
    ['size', 'string', 'default'],
    ['orientation', 'string', 'horizontal'],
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
