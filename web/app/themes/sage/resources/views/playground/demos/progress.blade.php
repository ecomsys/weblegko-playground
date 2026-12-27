<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Progress displays how much of a task or quota is complete as a horizontal bar. Use it for uploads, onboarding steps, profile completeness and storage usage. Pass <code>value</code> and optionally <code>max</code>; the component clamps the filled part between 0 and 100% and exposes progressbar semantics to assistive technology. The component renders on the server and also includes a small Alpine component, <code>uiProgress</code>, for client-side value updates without a full re-render.
  </p>

  <x-playground.example
    title="Interactive playground"
    description="Try every control to see how the bar, slider, number input and buttons stay in sync. Quick buttons jump to fixed percentages, the slider changes the value with pointer or keyboard, the number input accepts values from 0 to 100, Increase and Decrease change the value by 10, and Reset returns to the initial value 25."
    note="The bar is updated through the library Alpine component <code>uiProgress</code>: the demo dispatches <code>ui-progress-set</code> with <code>detail.value</code> on the progressbar. The slider uses <code>ui-slider-set</code> and sends <code>ui-slider-change</code> back when the user moves it. All values are clamped to 0–100; the number field and buttons reflect the clamped value.">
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
    title="Progress states"
    description="Show the same component at different stages of a task: Empty (0%), In Progress (25%), Halfway (50%), Almost Complete (90%) and Complete (100%). Keep the label and percentage outside the bar."
    note="At 0% the indicator is fully shifted out of the track; at 100% it fills the track. The default track is <code>h-1</code> with <code>bg-muted</code>; the indicator is <code>bg-primary</code>. Use <code>aria-label</code> on every bar because the component does not render visible text.">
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
    title="Labelled tasks"
    description="Pair Progress with a task name and a percentage. The component renders only the bar and its ARIA attributes, so the visible label and number are always yours."
    note="Keep the label short and put the number in a tabular-nums span so the text does not shift when the value changes. Use <code>aria-label</code> or <code>aria-labelledby</code> to give screen readers the same context.">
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
    title="Accessible labels"
    description="The progressbar has no visible label. Use aria-label for a short name or aria-labelledby to point at visible text. aria-valuetext is passed through for a human-readable value such as &quot;72 percent&quot; or &quot;3 of 4 GB&quot;."
    note="The component computes <code>aria-valuemin</code>, <code>aria-valuemax</code> and <code>aria-valuenow</code> and excludes them from custom attributes. <code>aria-label</code>, <code>aria-labelledby</code> and <code>aria-valuetext</code> are passed to the root element unchanged. Progress is not focusable and has no keyboard interaction.">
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
    title="Simulation: start, pause, resume and reset"
    description="Start Simulation resets the bar to 0% and advances it by 2% every 100 ms until 100%. Pause stops the timer, Resume continues from the current value, and Reset returns to 0% and stops the timer. The simulation stops automatically at 100% and shows Completed."
    note="Only one timer can exist: every start or resume clears the previous interval first, Start is disabled while running or paused, and repeated calls to the controller are ignored. The timer is cleared on <code>pagehide</code> and in Alpine <code>destroy()</code>. The bar honours <code>prefers-reduced-motion</code>: the indicator has <code>motion-reduce:transition-none</code>, so with reduced motion it jumps between values without the CSS transition.">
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
    title="Scenario: file upload"
    description="A realistic upload row with the visible label &quot;Uploading file&quot; and a dynamic percentage. Upload next chunk adds 15% (up to 100%); Reset returns to 35%."
    note="The value lives in Alpine and is sent to the progressbar with <code>ui-progress-set</code>, so <code>aria-valuenow</code>, <code>data-value</code> and the fill update together. In a real upload, replace the button with progress events from your uploader or a Livewire property and re-render or dispatch the same event.">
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
    title="Scenario: installing application"
    description="An installation row with the visible label &quot;Installing application&quot; and a changing value. Next step advances by 25% through 0%, 25%, 50%, 75% and 100%; Reset returns to 0%."
    note="The percentage label and the Progress bar share the same Alpine value. When the bar reaches 100% the Next step button is disabled.">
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
    title="Scenario: several tasks"
    description="Render several Progress bars with different values to show a group of independent tasks or a checklist. Each bar has its own value and accessible name."
    note="Give each progressbar a unique <code>aria-label</code> or <code>aria-labelledby</code> so screen-reader users can tell the tasks apart. Progress has no built-in list layout; the spacing and labels are ordinary Tailwind markup.">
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
    title="Custom size and colour"
    description="Change the height, track colour and indicator colour with Tailwind utilities on class. Tailwind Merge lets h-2, h-3 and bg-* replace the default h-1 and bg-muted, while the arbitrary variant targets the inner indicator."
    note="Use <code>[&amp;_[data-slot=progress-indicator]]:bg-emerald-500</code> to colour the fill without changing the component. Sizes stay in rem: <code>h-1</code> is 0.25rem, <code>h-2</code> is 0.5rem and <code>h-3</code> is 0.75rem.">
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
    title="Custom maximum"
    description="Set max to work in steps, files, megabytes or any other unit. The filled part is (value / max) * 100, and aria-valuemax reports max. All three bars below show the same visual fill of 25% except the last one, which shows 3 of 10 = 30%."
    note="<code>value=25, max=100</code> gives 25%; <code>value=50, max=200</code> gives 25%; <code>value=3, max=10</code> gives 30%. The accessible value is <code>aria-valuenow=value</code>, so a screen reader reports the number in your own unit.">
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
    title="Edge values and clamping"
    description="Review what happens at the limits. A negative value becomes 0, a value above max becomes max, and max of 0 or less renders an empty bar. aria-valuenow always stays inside 0..max so assistive technology receives a valid range."
    note="For <code>value=-20</code> and <code>value=250</code> the visual fill and <code>aria-valuenow</code>, <code>data-value</code> are clamped: negative becomes 0, above max becomes max. With <code>max=0</code> the bar is empty, <code>aria-valuemax=0</code> and <code>aria-valuenow=0</code>. Non-numeric values also fall back to 0.">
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
    title="Blade code and dynamic values"
    description="Progress accepts a static value or a value from a PHP variable. This preview shows both; in a real application $progress usually comes from server logic or a JavaScript integration."
    note="Blade renders once on the server. Changing <code>$progress</code> in PHP later does not update the DOM by itself: the page must re-render (a new request, Livewire or an AJAX partial). For client-side updates without a full re-render, use the Alpine component <code>uiProgress</code>: call <code>Alpine.$data(root).setValue(50)</code> or dispatch <code>ui-progress-set</code> with <code>detail: { value: 50 }</code> on the progressbar. That updates <code>aria-valuenow</code>, <code>data-value</code> and the fill, as shown in the interactive examples above.">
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
    'title' => 'x-ui::progress',
    'description' => 'horizontal progress bar with progressbar accessibility semantics.',
    'props' => [
      ['value', 'string|int|float', '0', 'Allowed: any numeric value (numeric strings are converted); clamped to 0..max — negative becomes 0, above max becomes max, non-numeric becomes 0. Affects visuals: yes (the fill). Affects ARIA: yes (aria-valuenow, data-value).'],
      ['max', 'string|int|float', '100', 'Allowed: positive numbers; 0, negative or non-numeric values render an empty bar with aria-valuemax=0. Affects visuals: yes (the percentage). Affects ARIA: yes (aria-valuemax, data-max).'],
      ['class', 'string', '—', 'Allowed: Tailwind utilities merged through Tailwind Merge. Use height utilities (h-2, h-3), track colour (bg-amber-500/15) or indicator colour with the arbitrary variant [&_[data-slot=progress-indicator]]:bg-emerald-500. Affects visuals: yes.'],
      ['aria-label', 'string', '—', 'Allowed: any string. Accessible name of the progressbar. Passed to the root element. Affects visuals: no; used by assistive technology.'],
      ['aria-labelledby', 'string', '—', 'Allowed: id of a visible element. Labels the progressbar. Passed to the root element. Affects visuals: no; used by assistive technology.'],
      ['aria-valuetext', 'string', '—', 'Allowed: any string. Optional human-readable text for the current value, for example &quot;3 of 4 GB&quot;. Passed to the root element unchanged. Affects visuals: no; not generated.'],
      ['any attributes', 'attributes', '—', 'Allowed: other attributes such as id or data-*; passed to the root element. The ARIA value attributes (aria-valuemin, aria-valuemax, aria-valuenow) and role are computed by the component and cannot be overridden. Affects visuals: only if the attribute is styled with CSS.'],
    ],
    'events' => [
      ['ui-progress-change', '{ value: number, max: number, percentage: number }', 'Dispatched by uiProgress when setValue or ui-progress-set changes the value. Bubbles.'],
    ],
    'slots' => [],
    'notes' => '<p>Markup: root <code>div</code> with <code>role=&quot;progressbar&quot;</code>, <code>aria-valuemin=&quot;0&quot;</code>, <code>aria-valuemax</code> (resolved max), <code>aria-valuenow</code> (clamped value), <code>data-slot=&quot;progress&quot;</code>, <code>data-value</code>, <code>data-max</code> and <code>x-data=&quot;uiProgress({value, max})&quot;</code>. The child <code>div</code> with <code>data-slot=&quot;progress-indicator&quot;</code> has <code>size-full flex-1 bg-primary transition-all motion-reduce:transition-none</code> and an inline <code>transform: translateX(-N%)</code> that creates the fill. The track is <code>relative flex h-1 w-full items-center overflow-x-hidden rounded-full bg-muted</code>.</p>
      <p class="mt-2">Value handling: <code>resolvedMax = max(0, numeric(max))</code>, <code>current = max(0, min(resolvedMax, numeric(value)))</code>, <code>percentage = resolvedMax &gt; 0 ? current / resolvedMax * 100 : 0</code>. Examples: <code>value=25, max=100</code> gives 25%; <code>value=50, max=200</code> gives 25%; <code>value=3, max=10</code> gives 30%. Negative values render empty; values over max render full; <code>max=0</code> or negative renders empty. <code>aria-valuenow</code> is clamped, so it never exceeds <code>aria-valuemax</code>. There is no separate indeterminate state; use a Skeleton or Spinner when progress is unknown.</p>
      <p class="mt-2">Dynamic values: the Alpine component <code>uiProgress</code> listens to <code>ui-progress-set</code> on the progressbar root with <code>detail.value</code> and exposes <code>setValue(value)</code>. Both update <code>aria-valuenow</code>, <code>data-value</code>, <code>aria-valuemax</code> and the indicator style, then dispatch <code>ui-progress-change</code> when the value changed. Example: <code>const root = $refs.progressWrap.querySelector(&quot;[data-slot=progress]&quot;); root.dispatchEvent(new CustomEvent(&quot;ui-progress-set&quot;, { detail: { value: 60 } }));</code> or <code>Alpine.$data(root).setValue(60)</code>. Multiple progress bars work independently. <code>max</code> is set at render time; to change it, re-render the component. The component has no polling and no timers. In server-rendered apps, update <code>value</code> on the server (Livewire, a full request) or patch it with the Alpine API from JavaScript; Blade alone does not update the DOM when a PHP variable changes.</p>
      <p class="mt-2">A11y: the component has no built-in visible label or percentage text — add your own label row and set <code>aria-label</code> or <code>aria-labelledby</code>. <code>aria-valuetext</code> is not generated, so add it when the visual fill needs a textual equivalent such as &quot;3 of 4 GB&quot;. Progress has no focusable element and no keyboard interaction.</p>
      <p class="mt-2">Styling and limitations: no variants, sizes, vertical orientation or label slot are built in; width is 100% of the parent, so constrain it with a wrapper or <code>class</code>. <code>class</code> is merged with Tailwind Merge: height and track colour override the defaults, and <code>[&amp;_[data-slot=progress-indicator]]:bg-emerald-500</code> colours the indicator. The transition respects <code>prefers-reduced-motion</code> through <code>motion-reduce:transition-none</code>. Only <code>value</code> and <code>max</code> are props; all other supported attributes are listed above.</p>',
  ])
</div>
