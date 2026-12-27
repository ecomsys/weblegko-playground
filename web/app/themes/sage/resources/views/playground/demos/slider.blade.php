<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Slider selects a number or a range with one or two thumbs. It supports horizontal and vertical orientation, mouse, touch and keyboard control, ARIA attributes on each thumb, hidden inputs for forms and a <code>ui-slider-change</code> event.
  </p>

  <x-playground.example
    title="Single slider"
    description="Pass a number to value for one thumb. min, max and step define the allowed values. Drag the thumb or click the track; the value is shown below."
    note="The track is 0.25rem high and the thumb is 0.75rem — sizes stay in rem and scale with the root font size.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ volume: 60 }" x-on:ui-slider-change="volume = $event.detail.value">
        <div class="flex items-center justify-between text-sm">
          <span class="font-medium">Volume</span>
          <span class="text-muted-foreground"><span x-text="volume">60</span>%</span>
        </div>
        <x-ui::slider :value="60" :min="0" :max="100" :step="1" aria-label="Volume" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ volume: 60 }" x-on:ui-slider-change="volume = $event.detail.value">
  <div class="flex items-center justify-between text-sm">
    <span class="font-medium">Volume</span>
    <span class="text-muted-foreground"><span x-text="volume">60</span>%</span>
  </div>
  <x-ui::slider :value="60" :min="0" :max="100" :step="1" aria-label="Volume" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Step and custom range"
    description="Use step to snap values and a custom min/max for other scales. This example steps by 5 from -20 to 120."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ temp: 20 }" x-on:ui-slider-change="temp = $event.detail.value">
        <div class="flex items-center justify-between text-sm">
          <span class="font-medium">Temperature</span>
          <span class="text-muted-foreground"><span x-text="temp">20</span> °C</span>
        </div>
        <x-ui::slider :value="20" :min="-20" :max="120" :step="5" aria-label="Temperature" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ temp: 20 }" x-on:ui-slider-change="temp = $event.detail.value">
  <div class="flex items-center justify-between text-sm">
    <span class="font-medium">Temperature</span>
    <span class="text-muted-foreground"><span x-text="temp">20</span> °C</span>
  </div>
  <x-ui::slider :value="20" :min="-20" :max="120" :step="5" aria-label="Temperature" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Range slider with two thumbs"
    description="Pass an array of two numbers to value to get a range slider. Thumbs cannot cross each other and keep at least one step between them. The aria-label for each thumb is set with the labels prop."
    note="The event detail value is an array of two numbers. Use <code>detail.values</code> when you always need an array, also for one thumb.">
    <x-slot:preview>
      <div class="grid max-w-md gap-3" x-data="{ price: [200, 800] }" x-on:ui-slider-change="price = $event.detail.value">
        <div class="flex items-center justify-between text-sm">
          <span class="font-medium">Price range</span>
          <span class="text-muted-foreground">$<span x-text="price[0]">200</span> – $<span x-text="price[1]">800</span></span>
        </div>
        <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-3" x-data="{ price: [200, 800] }" x-on:ui-slider-change="price = $event.detail.value">
  <div class="flex items-center justify-between text-sm">
    <span class="font-medium">Price range</span>
    <span class="text-muted-foreground">$<span x-text="price[0]">200</span> – $<span x-text="price[1]">800</span></span>
  </div>
  <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Value labels above thumbs"
    description="Place your own bubbles above the track and move them with the live values. This is a common pattern for filters and price selectors."
    note="The example uses the slider scale: <code>(value - min) / (max - min) * 100%</code>. The bubbles do not block pointer events, so dragging works under them.">
    <x-slot:preview>
      <div class="max-w-md pt-10" x-data="{ range: [200, 800] }" x-on:ui-slider-change="range = $event.detail.value">
        <div class="relative">
          <div class="pointer-events-none absolute inset-x-0 -top-9 h-6" aria-hidden="true">
            <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[0] / 1000 * 100) + '%'" x-text="'$' + range[0]">$200</span>
            <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[1] / 1000 * 100) + '%'" x-text="'$' + range[1]">$800</span>
          </div>
          <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md pt-10" x-data="{ range: [200, 800] }" x-on:ui-slider-change="range = $event.detail.value">
  <div class="relative">
    <div class="pointer-events-none absolute inset-x-0 -top-9 h-6" aria-hidden="true">
      <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[0] / 1000 * 100) + '%'" x-text="'$' + range[0]">$200</span>
      <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[1] / 1000 * 100) + '%'" x-text="'$' + range[1]">$800</span>
    </div>
    <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Programmatic value change"
    description="Set the slider from your own code with the setValue method on the Alpine data. The buttons below jump to 25, 50 and 100. This pattern is useful for presets and reset buttons."
    note="Put <code>x-ref</code> on a wrapper element, find the slider root, then call <code>Alpine.$data(root).setValue(50)</code>. You can also dispatch a <code>ui-slider-set</code> event on the slider root with <code>detail.value</code>.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
        <div x-ref="opacityWrap">
          <x-ui::slider :value="50" aria-label="Opacity" />
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(25)">25%</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(50)">50%</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(100)">100%</x-ui::button>
        </div>
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
  <div x-ref="opacityWrap">
    <x-ui::slider :value="50" aria-label="Opacity" />
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(25)">25%</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(50)">50%</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(100)">100%</x-ui::button>
  </div>
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled"
    description="A disabled slider dims, cannot be dragged, cannot be focused and does not send events."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::slider :value="40" disabled aria-label="Disabled volume" />
        <x-ui::slider :value="[20, 80]" disabled :labels="['Disabled minimum', 'Disabled maximum']" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::slider :value="40" disabled aria-label="Disabled volume" />
<x-ui::slider :value="[20, 80]" disabled :labels="['Disabled minimum', 'Disabled maximum']" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Vertical orientation"
    description="Set orientation=&quot;vertical&quot; for a column slider. The slider has a minimum height of 10rem and fills the parent height when the parent has a fixed height."
    note="Use vertical sliders for volume mixers, zoom controls and brightness. The value axis goes from bottom (min) to top (max).">
    <x-slot:preview>
      <div class="flex items-end gap-10" x-data="{ zoom: 40, bass: [20, 70] }" x-on:ui-slider-change="zoom = Array.isArray($event.detail.value) ? zoom : $event.detail.value">
        <div class="flex flex-col items-center gap-2">
          <x-ui::slider orientation="vertical" :value="40" aria-label="Zoom" />
          <span class="text-xs text-muted-foreground"><span x-text="zoom">40</span>%</span>
        </div>
        <div class="flex flex-col items-center gap-2">
          <x-ui::slider orientation="vertical" :value="[20, 70]" :labels="['Low', 'High']" x-on:ui-slider-change="bass = $event.detail.value" />
          <span class="text-xs text-muted-foreground"><span x-text="bass[0]">20</span>–<span x-text="bass[1]">70</span></span>
        </div>
        <div class="flex flex-col items-center gap-2">
          <x-ui::slider orientation="vertical" :value="30" disabled aria-label="Disabled zoom" />
          <span class="text-xs text-muted-foreground">Disabled</span>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-end gap-10" x-data="{ zoom: 40, bass: [20, 70] }" x-on:ui-slider-change="zoom = Array.isArray($event.detail.value) ? zoom : $event.detail.value">
  <div class="flex flex-col items-center gap-2">
    <x-ui::slider orientation="vertical" :value="40" aria-label="Zoom" />
    <span class="text-xs text-muted-foreground"><span x-text="zoom">40</span>%</span>
  </div>
  <div class="flex flex-col items-center gap-2">
    <x-ui::slider orientation="vertical" :value="[20, 70]" :labels="['Low', 'High']" x-on:ui-slider-change="bass = $event.detail.value" />
    <span class="text-xs text-muted-foreground"><span x-text="bass[0]">20</span>–<span x-text="bass[1]">70</span></span>
  </div>
  <div class="flex flex-col items-center gap-2">
    <x-ui::slider orientation="vertical" :value="30" disabled aria-label="Disabled zoom" />
    <span class="text-xs text-muted-foreground">Disabled</span>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Keyboard control"
    description="Each thumb is a focusable slider with role=&quot;slider&quot;. Tab moves to a thumb, Arrow keys change the value by one step, Page Up and Page Down change it by 10% of the range, and Home and End jump to min and max."
    note="Arrow Up and Arrow Down work for both orientations, so vertical sliders and keyboards without arrow left/right are usable. With two thumbs the focused thumb respects its neighbor bounds.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
        <x-ui::slider :value="50" :step="5" aria-label="Keyboard volume" />
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span> · focus a thumb and press an arrow key</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
  <x-ui::slider :value="50" :step="5" aria-label="Keyboard volume" />
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Form submission"
    description="Add a name and the slider renders hidden inputs with the current values. A single slider submits one value; a range slider submits two values under name[]."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-5" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::slider name="volume" :value="60" aria-label="Volume" />
        <x-ui::slider name="range" :value="[20, 80]" :labels="['Minimum', 'Maximum']" />
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-5" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::slider name="volume" :value="60" aria-label="Volume" />
  <x-ui::slider name="range" :value="[20, 80]" :labels="['Minimum', 'Maximum']" />
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::slider',
    'description' => 'renders a slider with one or more thumbs and hidden inputs when name is set.',
    'props' => [
      ['value', 'number|array', '0', 'Initial value. A number gives one thumb; an array of numbers gives a range slider with one thumb per item.'],
      ['min', 'number', '0', 'Minimum value.'],
      ['max', 'number', '100', 'Maximum value.'],
      ['step', 'number', '1', 'Step between allowed values.'],
      ['disabled', 'bool', 'false', 'Disables dragging, focus and events.'],
      ['orientation', 'string', 'horizontal', 'horizontal or vertical.'],
      ['name', 'string|null', 'null', 'Form field name. Hidden inputs are rendered with the current values; ranges use name[].'],
      ['id', 'string|null', 'null', 'Id of the slider root element.'],
      ['labels', 'string|array|null', 'null', 'ARIA labels for the thumbs. A string is used for all thumbs; an array sets one label per thumb.'],
      ['aria-label', 'string', '—', 'Fallback label when labels is not set. The attribute is removed from the root and placed on the thumb.'],
    ],
    'events' => [
      ['ui-slider-change', '{ value: number|number[], values: number[] }', 'Dispatched when a value changes. Bubbles.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Programmatic control</p>
      <p class="mt-1">Each thumb has <code>role=&quot;slider&quot;</code>, <code>aria-valuemin</code>, <code>aria-valuemax</code>, <code>aria-valuenow</code>, <code>aria-orientation</code> and <code>aria-disabled</code>. The range cannot cross: a thumb stops one step before its neighbor. Use <code>Alpine.$data($refs.slider).setValue(value)</code> or dispatch <code>ui-slider-set</code> on the root with <code>detail.value</code> to change the value from code. The component supports mouse, touch and keyboard: arrows, Home, End, Page Up and Page Down.</p>',
  ])
</div>
