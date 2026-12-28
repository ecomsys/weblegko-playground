@php
$c = app(\App\Content\ContentRepository::class)->demo('progress')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="interactive-playground"
  :title="$c['examples']['interactive-playground']['title']"
  :description="$c['examples']['interactive-playground']['description'] ?? null"
  :note="$c['examples']['interactive-playground']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-xl gap-5" x-data="{
        initial: 25,
        value: 25,
        max: 100,
        step: 10,
        clamp(raw) {
          const number = Number(raw);
          return Number.isFinite(number) ? Math.max(0, Math.min(this.max, Math.round(number))) : 0;
        },
        send(ref, slot, event, value) {
          this.$refs[ref]?.querySelector('[data-slot=' + slot + ']')?.dispatchEvent(new CustomEvent(event, { detail: { value } }));
        },
        setValue(raw, source = 'ui') {
          const next = this.clamp(raw);
          this.value = next;
          if (source !== 'slider') this.send('sliderWrap', 'slider', 'ui-slider-set', next);
          this.send('progressWrap', 'progress', 'ui-progress-set', next);
          if (this.$refs.number && this.$refs.number.value !== String(next)) {
            this.$refs.number.value = String(next);
          }
        },
        onSlider(raw) {
          if (this.clamp(raw) !== this.value) this.setValue(raw, 'slider');
        },
        onNumberInput(event) {
          if (event.target.value !== '') this.setValue(event.target.value, 'number');
        },
        onNumberChange(event) {
          this.setValue(event.target.value === '' ? 0 : event.target.value, 'number');
        },
        increase() {
          this.setValue(this.value + this.step);
        },
        decrease() {
          this.setValue(this.value - this.step);
        },
        reset() {
          this.setValue(this.initial);
        }
      }">
        <div class="flex items-end justify-between gap-3">
          <div class="space-y-1">
            <p class="text-sm font-medium">Interactive progress</p>
            <p class="text-xs text-muted-foreground">Value: <span x-text="value">25</span> / <span x-text="max">100</span></p>
          </div>
          <span class="text-2xl font-semibold tabular-nums" x-text="value + '%'">25%</span>
        </div>

        <div x-ref="progressWrap">
          <x-ui::progress :value="25" aria-label="Interactive progress value" />
        </div>

        <div class="space-y-2">
          <p class="text-xs font-medium text-muted-foreground">Quick set</p>
          <div class="flex flex-wrap gap-2">
            <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(0)">0%</x-ui::button>
            <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(10)">10%</x-ui::button>
            <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(25)">25%</x-ui::button>
            <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(50)">50%</x-ui::button>
            <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(75)">75%</x-ui::button>
            <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(100)">100%</x-ui::button>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
          <div class="grid gap-2" x-ref="sliderWrap" x-on:ui-slider-change="onSlider($event.detail.value)">
            <div class="flex items-center justify-between text-xs text-muted-foreground">
              <span>Slider (0–100)</span>
              <span x-text="value">25</span>
            </div>
            <x-ui::slider :value="25" :min="0" :max="100" :step="1" aria-label="Progress value slider" />
          </div>
          <div class="grid gap-2">
            <label for="progress-number" class="text-xs text-muted-foreground">Value input</label>
            <div class="flex items-center gap-2">
              <x-ui::input id="progress-number" type="number" min="0" max="100" step="1" value="25" class="w-20"
                x-ref="number" x-on:input="onNumberInput($event)" x-on:change="onNumberChange($event)" />
              <span class="text-sm text-muted-foreground">%</span>
            </div>
          </div>
        </div>

        <div class="flex flex-wrap gap-2">
          <x-ui::button type="button" variant="secondary" size="sm" x-on:click="decrease()" x-bind:disabled="value <= 0">Decrease (-10)</x-ui::button>
          <x-ui::button type="button" variant="secondary" size="sm" x-on:click="increase()" x-bind:disabled="value >= 100">Increase (+10)</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="reset()">Reset</x-ui::button>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-5" x-data="{
  initial: 25,
  value: 25,
  max: 100,
  step: 10,
  clamp(raw) {
    const number = Number(raw);
    return Number.isFinite(number) ? Math.max(0, Math.min(this.max, Math.round(number))) : 0;
  },
  send(ref, slot, event, value) {
    this.$refs[ref]?.querySelector('[data-slot=' + slot + ']')?.dispatchEvent(new CustomEvent(event, { detail: { value } }));
  },
  setValue(raw, source = 'ui') {
    const next = this.clamp(raw);
    this.value = next;
    if (source !== 'slider') this.send('sliderWrap', 'slider', 'ui-slider-set', next);
    this.send('progressWrap', 'progress', 'ui-progress-set', next);
    if (this.$refs.number && this.$refs.number.value !== String(next)) {
      this.$refs.number.value = String(next);
    }
  },
  onSlider(raw) {
    if (this.clamp(raw) !== this.value) this.setValue(raw, 'slider');
  },
  onNumberInput(event) {
    if (event.target.value !== '') this.setValue(event.target.value, 'number');
  },
  onNumberChange(event) {
    this.setValue(event.target.value === '' ? 0 : event.target.value, 'number');
  },
  increase() {
    this.setValue(this.value + this.step);
  },
  decrease() {
    this.setValue(this.value - this.step);
  },
  reset() {
    this.setValue(this.initial);
  }
}">
  <div class="flex items-end justify-between gap-3">
    <div class="space-y-1">
      <p class="text-sm font-medium">Interactive progress</p>
      <p class="text-xs text-muted-foreground">Value: <span x-text="value">25</span> / <span x-text="max">100</span></p>
    </div>
    <span class="text-2xl font-semibold tabular-nums" x-text="value + '%'">25%</span>
  </div>

  <div x-ref="progressWrap">
    <x-ui::progress :value="25" aria-label="Interactive progress value" />
  </div>

  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Quick set</p>
    <div class="flex flex-wrap gap-2">
      <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(0)">0%</x-ui::button>
      <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(10)">10%</x-ui::button>
      <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(25)">25%</x-ui::button>
      <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(50)">50%</x-ui::button>
      <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(75)">75%</x-ui::button>
      <x-ui::button type="button" variant="outline" size="sm" x-on:click="setValue(100)">100%</x-ui::button>
    </div>
  </div>

  <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
    <div class="grid gap-2" x-ref="sliderWrap" x-on:ui-slider-change="onSlider($event.detail.value)">
      <div class="flex items-center justify-between text-xs text-muted-foreground">
        <span>Slider (0–100)</span>
        <span x-text="value">25</span>
      </div>
      <x-ui::slider :value="25" :min="0" :max="100" :step="1" aria-label="Progress value slider" />
    </div>
    <div class="grid gap-2">
      <label for="progress-number" class="text-xs text-muted-foreground">Value input</label>
      <div class="flex items-center gap-2">
        <x-ui::input id="progress-number" type="number" min="0" max="100" step="1" value="25" class="w-20"
          x-ref="number" x-on:input="onNumberInput($event)" x-on:change="onNumberChange($event)" />
        <span class="text-sm text-muted-foreground">%</span>
      </div>
    </div>
  </div>

  <div class="flex flex-wrap gap-2">
    <x-ui::button type="button" variant="secondary" size="sm" x-on:click="decrease()" x-bind:disabled="value <= 0">Decrease (-10)</x-ui::button>
    <x-ui::button type="button" variant="secondary" size="sm" x-on:click="increase()" x-bind:disabled="value >= 100">Increase (+10)</x-ui::button>
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="reset()">Reset</x-ui::button>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="progress-states"
  :title="$c['examples']['progress-states']['title']"
  :description="$c['examples']['progress-states']['description'] ?? null"
  :note="$c['examples']['progress-states']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-4">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Empty</span>
            <span class="text-muted-foreground">0%</span>
          </div>
          <x-ui::progress :value="0" aria-label="Empty" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">In Progress</span>
            <span class="text-muted-foreground">25%</span>
          </div>
          <x-ui::progress :value="25" aria-label="In Progress" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Halfway</span>
            <span class="text-muted-foreground">50%</span>
          </div>
          <x-ui::progress :value="50" aria-label="Halfway" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Almost Complete</span>
            <span class="text-muted-foreground">90%</span>
          </div>
          <x-ui::progress :value="90" aria-label="Almost Complete" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Complete</span>
            <span class="text-muted-foreground">100%</span>
          </div>
          <x-ui::progress :value="100" aria-label="Complete" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-4">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Empty</span>
      <span class="text-muted-foreground">0%</span>
    </div>
    <x-ui::progress :value="0" aria-label="Empty" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">In Progress</span>
      <span class="text-muted-foreground">25%</span>
    </div>
    <x-ui::progress :value="25" aria-label="In Progress" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Halfway</span>
      <span class="text-muted-foreground">50%</span>
    </div>
    <x-ui::progress :value="50" aria-label="Halfway" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Almost Complete</span>
      <span class="text-muted-foreground">90%</span>
    </div>
    <x-ui::progress :value="90" aria-label="Almost Complete" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Complete</span>
      <span class="text-muted-foreground">100%</span>
    </div>
    <x-ui::progress :value="100" aria-label="Complete" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="labelled-tasks"
  :title="$c['examples']['labelled-tasks']['title']"
  :description="$c['examples']['labelled-tasks']['description'] ?? null"
  :note="$c['examples']['labelled-tasks']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Uploading files</span>
            <span class="tabular-nums text-muted-foreground">64%</span>
          </div>
          <x-ui::progress :value="64" aria-label="Uploading files" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Installing dependencies</span>
            <span class="tabular-nums text-muted-foreground">35%</span>
          </div>
          <x-ui::progress :value="35" aria-label="Installing dependencies" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Processing data</span>
            <span class="tabular-nums text-muted-foreground">82%</span>
          </div>
          <x-ui::progress :value="82" aria-label="Processing data" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Downloading update</span>
            <span class="tabular-nums text-muted-foreground">12%</span>
          </div>
          <x-ui::progress :value="12" aria-label="Downloading update" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-5">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Uploading files</span>
      <span class="tabular-nums text-muted-foreground">64%</span>
    </div>
    <x-ui::progress :value="64" aria-label="Uploading files" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Installing dependencies</span>
      <span class="tabular-nums text-muted-foreground">35%</span>
    </div>
    <x-ui::progress :value="35" aria-label="Installing dependencies" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Processing data</span>
      <span class="tabular-nums text-muted-foreground">82%</span>
    </div>
    <x-ui::progress :value="82" aria-label="Processing data" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Downloading update</span>
      <span class="tabular-nums text-muted-foreground">12%</span>
    </div>
    <x-ui::progress :value="12" aria-label="Downloading update" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="accessible-labels"
  :title="$c['examples']['accessible-labels']['title']"
  :description="$c['examples']['accessible-labels']['description'] ?? null"
  :note="$c['examples']['accessible-labels']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <div class="space-y-2">
          <p class="text-sm font-medium">aria-label</p>
          <x-ui::progress :value="40" aria-label="Uploading file" />
        </div>
        <div class="space-y-2">
          <span id="progress-storage-label" class="text-sm font-medium">Storage used (72%)</span>
          <x-ui::progress :value="72" aria-labelledby="progress-storage-label" aria-valuetext="72 percent" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-5">
  <div class="space-y-2">
    <p class="text-sm font-medium">aria-label</p>
    <x-ui::progress :value="40" aria-label="Uploading file" />
  </div>
  <div class="space-y-2">
    <span id="progress-storage-label" class="text-sm font-medium">Storage used (72%)</span>
    <x-ui::progress :value="72" aria-labelledby="progress-storage-label" aria-valuetext="72 percent" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="simulation-start-pause-resume-and-reset"
  :title="$c['examples']['simulation-start-pause-resume-and-reset']['title']"
  :description="$c['examples']['simulation-start-pause-resume-and-reset']['description'] ?? null"
  :note="$c['examples']['simulation-start-pause-resume-and-reset']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-xl gap-4" x-data="{
        value: 0,
        max: 100,
        step: 2,
        delay: 100,
        status: 'idle',
        timer: null,
        clamp(raw) {
          const number = Number(raw);
          return Number.isFinite(number) ? Math.max(0, Math.min(this.max, number)) : 0;
        },
        percent() {
          return this.max > 0 ? (this.value / this.max) * 100 : 0;
        },
        statusLabel() {
          if (this.status === 'running') return 'Running';
          if (this.status === 'paused') return 'Paused';
          return this.value >= this.max ? 'Completed' : 'Idle';
        },
        clearTimer() {
          if (this.timer !== null) {
            clearInterval(this.timer);
            this.timer = null;
          }
        },
        setValue(raw) {
          this.value = this.clamp(raw);
          const root = this.$refs.progressWrap?.querySelector('[data-slot=progress]');
          root?.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.value } }));
        },
        run() {
          this.clearTimer();
          this.status = 'running';
          this.timer = setInterval(() => {
            const next = Math.min(this.max, this.value + this.step);
            this.setValue(next);
            if (next >= this.max) {
              this.clearTimer();
              this.status = 'idle';
            }
          }, this.delay);
        },
        start() {
          if (this.status === 'running') return;
          this.clearTimer();
          this.setValue(0);
          this.run();
        },
        pause() {
          if (this.status !== 'running') return;
          this.clearTimer();
          this.status = 'paused';
        },
        resume() {
          if (this.status !== 'paused') return;
          this.run();
        },
        reset() {
          this.clearTimer();
          this.status = 'idle';
          this.setValue(0);
        },
        init() {
          this.onPageHide = () => {
            this.clearTimer();
            this.status = 'idle';
          };
          window.addEventListener('pagehide', this.onPageHide);
        },
        destroy() {
          this.clearTimer();
          if (this.onPageHide) window.removeEventListener('pagehide', this.onPageHide);
        }
      }">
        <div class="flex items-end justify-between gap-3">
          <div class="space-y-1">
            <p class="text-sm font-medium">Progress simulation</p>
            <p class="text-xs text-muted-foreground">Status: <span x-text="statusLabel()">Idle</span> · <span x-text="step + '% every ' + delay + ' ms'">2% every 100 ms</span></p>
          </div>
          <span class="text-2xl font-semibold tabular-nums" x-text="Math.round(percent()) + '%'">0%</span>
        </div>

        <div x-ref="progressWrap">
          <x-ui::progress :value="0" aria-label="Simulated progress" />
        </div>

        <div class="flex flex-wrap gap-2">
          <x-ui::button type="button" size="sm" x-on:click="start()" x-bind:disabled="status === 'running' || status === 'paused'">Start Simulation</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="pause()" x-bind:disabled="status !== 'running'">Pause</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="resume()" x-bind:disabled="status !== 'paused'">Resume</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="reset()">Reset</x-ui::button>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-4" x-data="{
  value: 0,
  max: 100,
  step: 2,
  delay: 100,
  status: 'idle',
  timer: null,
  clamp(raw) {
    const number = Number(raw);
    return Number.isFinite(number) ? Math.max(0, Math.min(this.max, number)) : 0;
  },
  percent() {
    return this.max > 0 ? (this.value / this.max) * 100 : 0;
  },
  statusLabel() {
    if (this.status === 'running') return 'Running';
    if (this.status === 'paused') return 'Paused';
    return this.value >= this.max ? 'Completed' : 'Idle';
  },
  clearTimer() {
    if (this.timer !== null) {
      clearInterval(this.timer);
      this.timer = null;
    }
  },
  setValue(raw) {
    this.value = this.clamp(raw);
    const root = this.$refs.progressWrap?.querySelector('[data-slot=progress]');
    root?.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.value } }));
  },
  run() {
    this.clearTimer();
    this.status = 'running';
    this.timer = setInterval(() => {
      const next = Math.min(this.max, this.value + this.step);
      this.setValue(next);
      if (next >= this.max) {
        this.clearTimer();
        this.status = 'idle';
      }
    }, this.delay);
  },
  start() {
    if (this.status === 'running') return;
    this.clearTimer();
    this.setValue(0);
    this.run();
  },
  pause() {
    if (this.status !== 'running') return;
    this.clearTimer();
    this.status = 'paused';
  },
  resume() {
    if (this.status !== 'paused') return;
    this.run();
  },
  reset() {
    this.clearTimer();
    this.status = 'idle';
    this.setValue(0);
  },
  init() {
    this.onPageHide = () => {
      this.clearTimer();
      this.status = 'idle';
    };
    window.addEventListener('pagehide', this.onPageHide);
  },
  destroy() {
    this.clearTimer();
    if (this.onPageHide) window.removeEventListener('pagehide', this.onPageHide);
  }
}">
  <div class="flex items-end justify-between gap-3">
    <div class="space-y-1">
      <p class="text-sm font-medium">Progress simulation</p>
      <p class="text-xs text-muted-foreground">Status: <span x-text="statusLabel()">Idle</span> · <span x-text="step + '% every ' + delay + ' ms'">2% every 100 ms</span></p>
    </div>
    <span class="text-2xl font-semibold tabular-nums" x-text="Math.round(percent()) + '%'">0%</span>
  </div>

  <div x-ref="progressWrap">
    <x-ui::progress :value="0" aria-label="Simulated progress" />
  </div>

  <div class="flex flex-wrap gap-2">
    <x-ui::button type="button" size="sm" x-on:click="start()" x-bind:disabled="status === 'running' || status === 'paused'">Start Simulation</x-ui::button>
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="pause()" x-bind:disabled="status !== 'running'">Pause</x-ui::button>
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="resume()" x-bind:disabled="status !== 'paused'">Resume</x-ui::button>
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="reset()">Reset</x-ui::button>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="scenario-file-upload"
  :title="$c['examples']['scenario-file-upload']['title']"
  :description="$c['examples']['scenario-file-upload']['description'] ?? null"
  :note="$c['examples']['scenario-file-upload']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-4" x-data="{
        progress: 35,
        update(value) {
          this.progress = Math.max(0, Math.min(100, value));
          this.$refs.progressWrap?.querySelector('[data-slot=progress]')?.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.progress } }));
        }
      }">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Uploading file</span>
            <span class="tabular-nums text-muted-foreground" x-text="progress + '%'">35%</span>
          </div>
          <div x-ref="progressWrap">
            <x-ui::progress :value="35" aria-label="Uploading file" />
          </div>
        </div>
        <div class="flex flex-wrap gap-2">
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(progress + 15)" x-bind:disabled="progress >= 100">Upload next chunk</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(35)">Reset</x-ui::button>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-4" x-data="{
  progress: 35,
  update(value) {
    this.progress = Math.max(0, Math.min(100, value));
    this.$refs.progressWrap?.querySelector('[data-slot=progress]')?.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.progress } }));
  }
}">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Uploading file</span>
      <span class="tabular-nums text-muted-foreground" x-text="progress + '%'">35%</span>
    </div>
    <div x-ref="progressWrap">
      <x-ui::progress :value="35" aria-label="Uploading file" />
    </div>
  </div>
  <div class="flex flex-wrap gap-2">
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(progress + 15)" x-bind:disabled="progress >= 100">Upload next chunk</x-ui::button>
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(35)">Reset</x-ui::button>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="scenario-installing-application"
  :title="$c['examples']['scenario-installing-application']['title']"
  :description="$c['examples']['scenario-installing-application']['description'] ?? null"
  :note="$c['examples']['scenario-installing-application']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-4" x-data="{
        progress: 0,
        update(value) {
          this.progress = Math.max(0, Math.min(100, value));
          this.$refs.progressWrap?.querySelector('[data-slot=progress]')?.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.progress } }));
        }
      }">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Installing application</span>
            <span class="tabular-nums text-muted-foreground" x-text="progress + '%'">0%</span>
          </div>
          <div x-ref="progressWrap">
            <x-ui::progress :value="0" aria-label="Installing application" />
          </div>
        </div>
        <div class="flex flex-wrap gap-2">
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(progress + 25)" x-bind:disabled="progress >= 100">Next step</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(0)">Reset</x-ui::button>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-4" x-data="{
  progress: 0,
  update(value) {
    this.progress = Math.max(0, Math.min(100, value));
    this.$refs.progressWrap?.querySelector('[data-slot=progress]')?.dispatchEvent(new CustomEvent('ui-progress-set', { detail: { value: this.progress } }));
  }
}">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Installing application</span>
      <span class="tabular-nums text-muted-foreground" x-text="progress + '%'">0%</span>
    </div>
    <div x-ref="progressWrap">
      <x-ui::progress :value="0" aria-label="Installing application" />
    </div>
  </div>
  <div class="flex flex-wrap gap-2">
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(progress + 25)" x-bind:disabled="progress >= 100">Next step</x-ui::button>
    <x-ui::button type="button" variant="outline" size="sm" x-on:click="update(0)">Reset</x-ui::button>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="scenario-several-tasks"
  :title="$c['examples']['scenario-several-tasks']['title']"
  :description="$c['examples']['scenario-several-tasks']['description'] ?? null"
  :note="$c['examples']['scenario-several-tasks']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-5">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Preparing files</span>
            <span class="tabular-nums text-muted-foreground">100%</span>
          </div>
          <x-ui::progress :value="100" aria-label="Preparing files" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Uploading assets</span>
            <span class="tabular-nums text-muted-foreground">62%</span>
          </div>
          <x-ui::progress :value="62" aria-label="Uploading assets" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Verifying checksums</span>
            <span class="tabular-nums text-muted-foreground">28%</span>
          </div>
          <x-ui::progress :value="28" aria-label="Verifying checksums" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-5">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Preparing files</span>
      <span class="tabular-nums text-muted-foreground">100%</span>
    </div>
    <x-ui::progress :value="100" aria-label="Preparing files" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Uploading assets</span>
      <span class="tabular-nums text-muted-foreground">62%</span>
    </div>
    <x-ui::progress :value="62" aria-label="Uploading assets" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Verifying checksums</span>
      <span class="tabular-nums text-muted-foreground">28%</span>
    </div>
    <x-ui::progress :value="28" aria-label="Verifying checksums" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-size-and-colour"
  :title="$c['examples']['custom-size-and-colour']['title']"
  :description="$c['examples']['custom-size-and-colour']['description'] ?? null"
  :note="$c['examples']['custom-size-and-colour']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Default: h-1, primary</span>
            <span class="tabular-nums text-muted-foreground">60%</span>
          </div>
          <x-ui::progress :value="60" aria-label="Default size and colour" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">h-2, emerald indicator</span>
            <span class="tabular-nums text-muted-foreground">45%</span>
          </div>
          <x-ui::progress :value="45" class="h-2 [&_[data-slot=progress-indicator]]:bg-emerald-500" aria-label="Thick emerald progress" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">h-3, amber indicator and tinted track</span>
            <span class="tabular-nums text-muted-foreground">80%</span>
          </div>
          <x-ui::progress :value="80" class="h-3 bg-amber-500/15 [&_[data-slot=progress-indicator]]:bg-amber-500" aria-label="Thick amber progress" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-5">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Default: h-1, primary</span>
      <span class="tabular-nums text-muted-foreground">60%</span>
    </div>
    <x-ui::progress :value="60" aria-label="Default size and colour" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">h-2, emerald indicator</span>
      <span class="tabular-nums text-muted-foreground">45%</span>
    </div>
    <x-ui::progress :value="45" class="h-2 [&_[data-slot=progress-indicator]]:bg-emerald-500" aria-label="Thick emerald progress" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">h-3, amber indicator and tinted track</span>
      <span class="tabular-nums text-muted-foreground">80%</span>
    </div>
    <x-ui::progress :value="80" class="h-3 bg-amber-500/15 [&_[data-slot=progress-indicator]]:bg-amber-500" aria-label="Thick amber progress" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-maximum"
  :title="$c['examples']['custom-maximum']['title']"
  :description="$c['examples']['custom-maximum']['description'] ?? null"
  :note="$c['examples']['custom-maximum']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-5">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=25, max=100</span>
            <span class="tabular-nums text-muted-foreground">25%</span>
          </div>
          <x-ui::progress :value="25" :max="100" aria-label="25 of 100" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=50, max=200</span>
            <span class="tabular-nums text-muted-foreground">25%</span>
          </div>
          <x-ui::progress :value="50" :max="200" aria-label="50 of 200" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=3, max=10</span>
            <span class="tabular-nums text-muted-foreground">30%</span>
          </div>
          <x-ui::progress :value="3" :max="10" aria-label="3 of 10" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-5">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=25, max=100</span>
      <span class="tabular-nums text-muted-foreground">25%</span>
    </div>
    <x-ui::progress :value="25" :max="100" aria-label="25 of 100" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=50, max=200</span>
      <span class="tabular-nums text-muted-foreground">25%</span>
    </div>
    <x-ui::progress :value="50" :max="200" aria-label="50 of 200" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=3, max=10</span>
      <span class="tabular-nums text-muted-foreground">30%</span>
    </div>
    <x-ui::progress :value="3" :max="10" aria-label="3 of 10" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="edge-values-and-clamping"
  :title="$c['examples']['edge-values-and-clamping']['title']"
  :description="$c['examples']['edge-values-and-clamping']['description'] ?? null"
  :note="$c['examples']['edge-values-and-clamping']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-5">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=0</span>
            <span class="tabular-nums text-muted-foreground">aria-valuenow=0</span>
          </div>
          <x-ui::progress :value="0" aria-label="Zero value" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=100</span>
            <span class="tabular-nums text-muted-foreground">aria-valuenow=100</span>
          </div>
          <x-ui::progress :value="100" aria-label="Complete value" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=-20</span>
            <span class="tabular-nums text-muted-foreground">clamped to 0</span>
          </div>
          <x-ui::progress :value="-20" aria-label="Negative value clamped to zero" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=250, max=100</span>
            <span class="tabular-nums text-muted-foreground">clamped to 100</span>
          </div>
          <x-ui::progress :value="250" :max="100" aria-label="Value above max clamped to max" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-mono text-xs">value=50, max=0</span>
            <span class="tabular-nums text-muted-foreground">empty</span>
          </div>
          <x-ui::progress :value="50" :max="0" aria-label="Zero max renders empty" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-5">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=0</span>
      <span class="tabular-nums text-muted-foreground">aria-valuenow=0</span>
    </div>
    <x-ui::progress :value="0" aria-label="Zero value" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=100</span>
      <span class="tabular-nums text-muted-foreground">aria-valuenow=100</span>
    </div>
    <x-ui::progress :value="100" aria-label="Complete value" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=-20</span>
      <span class="tabular-nums text-muted-foreground">clamped to 0</span>
    </div>
    <x-ui::progress :value="-20" aria-label="Negative value clamped to zero" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=250, max=100</span>
      <span class="tabular-nums text-muted-foreground">clamped to 100</span>
    </div>
    <x-ui::progress :value="250" :max="100" aria-label="Value above max clamped to max" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-mono text-xs">value=50, max=0</span>
      <span class="tabular-nums text-muted-foreground">empty</span>
    </div>
    <x-ui::progress :value="50" :max="0" aria-label="Zero max renders empty" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="blade-code-and-dynamic-values"
  :title="$c['examples']['blade-code-and-dynamic-values']['title']"
  :description="$c['examples']['blade-code-and-dynamic-values']['description'] ?? null"
  :note="$c['examples']['blade-code-and-dynamic-values']['note'] ?? null"
>
    <x-slot:preview>
      @php($progress = 40)
      <div class="grid max-w-sm gap-5">
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Static value</span>
            <span class="tabular-nums text-muted-foreground">50%</span>
          </div>
          <x-ui::progress :value="50" aria-label="Static progress" />
        </div>
        <div class="space-y-2">
          <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium">Value from PHP variable</span>
            <span class="tabular-nums text-muted-foreground">{{ $progress }}%</span>
          </div>
          <x-ui::progress :value="$progress" aria-label="Progress from PHP variable" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
@php($progress = 40)
<div class="grid max-w-sm gap-5">
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Static value</span>
      <span class="tabular-nums text-muted-foreground">50%</span>
    </div>
    <x-ui::progress :value="50" aria-label="Static progress" />
  </div>
  <div class="space-y-2">
    <div class="flex items-center justify-between gap-3 text-sm">
      <span class="font-medium">Value from PHP variable</span>
      <span class="tabular-nums text-muted-foreground">{{ $progress }}%</span>
    </div>
    <x-ui::progress :value="$progress" aria-label="Progress from PHP variable" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'progress',
  'title' => 'x-ui::progress',
  'props' => [
    ['value', 'string|int|float', '0'],
    ['max', 'string|int|float', '100'],
    ['class', 'string', '—'],
    ['aria-label', 'string', '—'],
    ['aria-labelledby', 'string', '—'],
    ['aria-valuetext', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-progress-change', '{ value: number, max: number, percentage: number }'],
  ],
  'slots' => [
  ],
])
</div>
