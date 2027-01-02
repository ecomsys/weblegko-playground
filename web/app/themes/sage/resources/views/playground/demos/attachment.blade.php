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
      const item = {
        id: this.nextId++,
        name: file.name,
        size: this.formatSize(file.size),
        kind: this.kindFor(file),
        type: this.typeFor(file),
        state: 'uploading',
        progress: 0,
        error: ''
      };
      this.files.push(item);
      this.runLifecycle(item);
    }
    event.target.value = '';
  },
  runLifecycle(file) {
    const step = () => {
      if (file.state !== 'uploading') return;
      file.progress = Math.min(100, file.progress + 25);
      if (file.progress >= 100) {
        file.state = 'processing';
        setTimeout(() => {
          file.state = Math.random() < 0.2 ? 'error' : 'done';
          if (file.state === 'error') file.error = 'Upload failed. Try again.';
        }, 700);
      } else {
        setTimeout(step, 220);
      }
    };
    setTimeout(step, 220);
  },
  retry(file) {
    file.state = 'uploading';
    file.progress = 0;
    file.error = '';
    this.runLifecycle(file);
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
  },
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
      <x-ui::attachment state="done" x-bind:data-state="file.state">
        <x-ui::attachment-media>
          <template x-if="file.state === 'uploading' || file.state === 'processing'">
            <x-ui::spinner />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'image'">
            <x-ui::icon name="image" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'archive'">
            <x-ui::icon name="archive" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'spreadsheet'">
            <x-ui::icon name="file-spreadsheet" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'code'">
            <x-ui::icon name="file-code" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && !['image','archive','spreadsheet','code'].includes(file.kind)">
            <x-ui::icon name="file-text" />
          </template>
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
          <x-ui::attachment-description x-text="file.type"></x-ui::attachment-description>
          <div x-show="file.state === 'uploading'" x-cloak class="mt-1.5 h-1 w-full overflow-hidden rounded-full bg-muted">
            <div class="h-full bg-primary transition-all duration-200" :style="'width: ' + file.progress + '%'"></div>
          </div>
          <p x-show="file.state === 'error'" x-cloak class="mt-1 text-xs text-destructive" x-text="file.error"></p>
          <p x-show="file.state === 'processing'" x-cloak class="mt-1 text-xs text-muted-foreground">Processing…</p>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" x-show="file.state === 'error'" x-cloak x-bind:aria-label="'Retry ' + file.name" @click="retry(file)">
            <x-ui::icon name="upload" />
          </x-ui::attachment-action>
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
      const item = {
        id: this.nextId++,
        name: file.name,
        size: this.formatSize(file.size),
        kind: this.kindFor(file),
        type: this.typeFor(file),
        state: 'uploading',
        progress: 0,
        error: ''
      };
      this.files.push(item);
      this.runLifecycle(item);
    }
    event.target.value = '';
  },
  runLifecycle(file) {
    const step = () => {
      if (file.state !== 'uploading') return;
      file.progress = Math.min(100, file.progress + 25);
      if (file.progress >= 100) {
        file.state = 'processing';
        setTimeout(() => {
          file.state = Math.random() < 0.2 ? 'error' : 'done';
          if (file.state === 'error') file.error = 'Upload failed. Try again.';
        }, 700);
      } else {
        setTimeout(step, 220);
      }
    };
    setTimeout(step, 220);
  },
  retry(file) {
    file.state = 'uploading';
    file.progress = 0;
    file.error = '';
    this.runLifecycle(file);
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
  },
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
      <x-ui::attachment state="done" x-bind:data-state="file.state">
        <x-ui::attachment-media>
          <template x-if="file.state === 'uploading' || file.state === 'processing'">
            <x-ui::spinner />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'image'">
            <x-ui::icon name="image" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'archive'">
            <x-ui::icon name="archive" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'spreadsheet'">
            <x-ui::icon name="file-spreadsheet" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && file.kind === 'code'">
            <x-ui::icon name="file-code" />
          </template>
          <template x-if="!(file.state === 'uploading' || file.state === 'processing') && !['image','archive','spreadsheet','code'].includes(file.kind)">
            <x-ui::icon name="file-text" />
          </template>
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
          <x-ui::attachment-description x-text="file.type"></x-ui::attachment-description>
          <div x-show="file.state === 'uploading'" x-cloak class="mt-1.5 h-1 w-full overflow-hidden rounded-full bg-muted">
            <div class="h-full bg-primary transition-all duration-200" :style="'width: ' + file.progress + '%'"></div>
          </div>
          <p x-show="file.state === 'error'" x-cloak class="mt-1 text-xs text-destructive" x-text="file.error"></p>
          <p x-show="file.state === 'processing'" x-cloak class="mt-1 text-xs text-muted-foreground">Processing…</p>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" x-show="file.state === 'error'" x-cloak x-bind:aria-label="'Retry ' + file.name" @click="retry(file)">
            <x-ui::icon name="upload" />
          </x-ui::attachment-action>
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
<div x-data="{
  files: Array.from({ length: 14 }, (_, i) => ({ id: i + 1, name: 'document-' + (i + 1) + '.pdf', size: (i + 1) + '.2 MB' })),
  nextId: 15,
  remove(id) { this.files = this.files.filter(file => file.id !== id); },
  restore() { this.files = Array.from({ length: 14 }, (_, i) => ({ id: i + 1, name: 'document-' + (i + 1) + '.pdf', size: (i + 1) + '.2 MB' })); this.nextId = 15; }
}" class="max-w-2xl space-y-3">
  <p class="text-xs text-muted-foreground">Drag the strip left or right.</p>
  <x-ui::attachment-group>
    <template x-for="file in files" :key="file.id">
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="file-text" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
          <x-ui::attachment-description x-text="'PDF · ' + file.size"></x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" x-bind:aria-label="'Remove ' + file.name" @click="remove(file.id)">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </template>
  </x-ui::attachment-group>
  <div x-show="!files.length" x-cloak class="rounded-lg border border-dashed border-border p-4 text-sm text-muted-foreground">
    All attachments removed.
    <x-ui::button type="button" variant="outline" size="sm" class="ms-2" @click="restore()">Restore list</x-ui::button>
  </div>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{
  files: Array.from({ length: 14 }, (_, i) => ({ id: i + 1, name: 'document-' + (i + 1) + '.pdf', size: (i + 1) + '.2 MB' })),
  nextId: 15,
  remove(id) { this.files = this.files.filter(file => file.id !== id); },
  restore() { this.files = Array.from({ length: 14 }, (_, i) => ({ id: i + 1, name: 'document-' + (i + 1) + '.pdf', size: (i + 1) + '.2 MB' })); this.nextId = 15; }
}" class="max-w-2xl space-y-3">
  <p class="text-xs text-muted-foreground">Drag the strip left or right.</p>
  <x-ui::attachment-group>
    <template x-for="file in files" :key="file.id">
      <x-ui::attachment>
        <x-ui::attachment-media>
          <x-ui::icon name="file-text" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title x-text="file.name"></x-ui::attachment-title>
          <x-ui::attachment-description x-text="'PDF · ' + file.size"></x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" x-bind:aria-label="'Remove ' + file.name" @click="remove(file.id)">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </template>
  </x-ui::attachment-group>
  <div x-show="!files.length" x-cloak class="rounded-lg border border-dashed border-border p-4 text-sm text-muted-foreground">
    All attachments removed.
    <x-ui::button type="button" variant="outline" size="sm" class="ms-2" @click="restore()">Restore list</x-ui::button>
  </div>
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
  <div x-data="{ downloaded: false, removed: false }" class="space-y-3">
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
          <x-ui::attachment-action type="button" aria-label="Preview research-summary.pdf" @click="$refs.previewDialog && Alpine.$data($refs.previewDialog).show()">
            <x-ui::icon name="eye" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Download research-summary.pdf" @click="downloaded = true; setTimeout(() => downloaded = false, 2000)">
            <x-ui::icon name="download" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Remove research-summary.pdf" @click="removed = true">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
        <x-ui::attachment-trigger type="button" aria-label="Preview research-summary.pdf" @click="$refs.previewDialog && Alpine.$data($refs.previewDialog).show()">Preview research-summary.pdf</x-ui::attachment-trigger>
      </x-ui::attachment>
    </div>
    <p x-show="removed" x-cloak class="text-sm text-muted-foreground">
      The parent component removed the attachment from its own state.
    </p>
    <p x-show="downloaded" x-cloak class="text-sm text-muted-foreground">
      Download started (demo).
    </p>

    <x-ui::dialog x-ref="previewDialog">
      <x-ui::dialog-content class="sm:max-w-md">
        <x-ui::dialog-header>
          <x-ui::dialog-title>research-summary.pdf</x-ui::dialog-title>
          <x-ui::dialog-description>Attachment preview (demo)</x-ui::dialog-description>
        </x-ui::dialog-header>
        <div class="flex items-center justify-center rounded-xl border border-border bg-muted/40 p-8">
          <x-ui::icon name="file-text" class="size-10 text-muted-foreground" />
        </div>
        <p class="text-sm text-muted-foreground">This is a local preview example. Real preview content is provided by the application.</p>
      </x-ui::dialog-content>
    </x-ui::dialog>
  </div>

  <div x-data="{ retried: false, removed: false }" class="space-y-3">
    <div x-show="!removed">
      <x-ui::attachment state="error">
        <x-ui::attachment-media>
          <x-ui::icon name="circle-alert" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>failed-upload.zip</x-ui::attachment-title>
          <x-ui::attachment-description>Upload failed. Retry or remove it.</x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" aria-label="Retry failed-upload.zip" @click="retried = true; setTimeout(() => retried = false, 2000)">
            <x-ui::icon name="upload" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Remove failed-upload.zip" @click="removed = true">
            <x-ui::icon name="trash-2" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </div>
    <p x-show="retried" x-cloak class="text-sm text-muted-foreground">
      Retry requested (demo).
    </p>
    <p x-show="removed" x-cloak class="text-sm text-muted-foreground">
      The parent component removed the attachment from its own state.
    </p>
  </div>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex max-w-2xl flex-col gap-6">
  <div x-data="{ downloaded: false, removed: false }" class="space-y-3">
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
          <x-ui::attachment-action type="button" aria-label="Preview research-summary.pdf" @click="$refs.previewDialog && Alpine.$data($refs.previewDialog).show()">
            <x-ui::icon name="eye" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Download research-summary.pdf" @click="downloaded = true; setTimeout(() => downloaded = false, 2000)">
            <x-ui::icon name="download" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Remove research-summary.pdf" @click="removed = true">
            <x-ui::icon name="x" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
        <x-ui::attachment-trigger type="button" aria-label="Preview research-summary.pdf" @click="$refs.previewDialog && Alpine.$data($refs.previewDialog).show()">Preview research-summary.pdf</x-ui::attachment-trigger>
      </x-ui::attachment>
    </div>
    <p x-show="removed" x-cloak class="text-sm text-muted-foreground">
      The parent component removed the attachment from its own state.
    </p>
    <p x-show="downloaded" x-cloak class="text-sm text-muted-foreground">
      Download started (demo).
    </p>

    <x-ui::dialog x-ref="previewDialog">
      <x-ui::dialog-content class="sm:max-w-md">
        <x-ui::dialog-header>
          <x-ui::dialog-title>research-summary.pdf</x-ui::dialog-title>
          <x-ui::dialog-description>Attachment preview (demo)</x-ui::dialog-description>
        </x-ui::dialog-header>
        <div class="flex items-center justify-center rounded-xl border border-border bg-muted/40 p-8">
          <x-ui::icon name="file-text" class="size-10 text-muted-foreground" />
        </div>
        <p class="text-sm text-muted-foreground">This is a local preview example. Real preview content is provided by the application.</p>
      </x-ui::dialog-content>
    </x-ui::dialog>
  </div>

  <div x-data="{ retried: false, removed: false }" class="space-y-3">
    <div x-show="!removed">
      <x-ui::attachment state="error">
        <x-ui::attachment-media>
          <x-ui::icon name="circle-alert" />
        </x-ui::attachment-media>
        <x-ui::attachment-content>
          <x-ui::attachment-title>failed-upload.zip</x-ui::attachment-title>
          <x-ui::attachment-description>Upload failed. Retry or remove it.</x-ui::attachment-description>
        </x-ui::attachment-content>
        <x-ui::attachment-actions>
          <x-ui::attachment-action type="button" aria-label="Retry failed-upload.zip" @click="retried = true; setTimeout(() => retried = false, 2000)">
            <x-ui::icon name="upload" />
          </x-ui::attachment-action>
          <x-ui::attachment-action type="button" aria-label="Remove failed-upload.zip" @click="removed = true">
            <x-ui::icon name="trash-2" />
          </x-ui::attachment-action>
        </x-ui::attachment-actions>
      </x-ui::attachment>
    </div>
    <p x-show="retried" x-cloak class="text-sm text-muted-foreground">
      Retry requested (demo).
    </p>
    <p x-show="removed" x-cloak class="text-sm text-muted-foreground">
      The parent component removed the attachment from its own state.
    </p>
  </div>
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
