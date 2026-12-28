@php
$c = app(\App\Content\ContentRepository::class)->demo('accordion')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-accordion"
  :title="$c['examples']['basic-accordion']['title']"
  :description="$c['examples']['basic-accordion']['description'] ?? null"
  :note="$c['examples']['basic-accordion']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::accordion type="single" collapsible value="item-1" class="w-full max-w-md">
        <x-ui::accordion-item value="item-1">
          <x-ui::accordion-trigger>Is it accessible?</x-ui::accordion-trigger>
          <x-ui::accordion-content>Yes. It adheres to the WAI-ARIA design pattern.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="item-2">
          <x-ui::accordion-trigger>Is it styled?</x-ui::accordion-trigger>
          <x-ui::accordion-content>Yes. It comes with default styles.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="item-3">
          <x-ui::accordion-trigger>Is it animated?</x-ui::accordion-trigger>
          <x-ui::accordion-content>Yes. It is animated by default.</x-ui::accordion-content>
        </x-ui::accordion-item>
      </x-ui::accordion>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::accordion type="single" collapsible value="item-1" class="w-full max-w-md">
  <x-ui::accordion-item value="item-1">
    <x-ui::accordion-trigger>Is it accessible?</x-ui::accordion-trigger>
    <x-ui::accordion-content>Yes. It adheres to the WAI-ARIA design pattern.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="item-2">
    <x-ui::accordion-trigger>Is it styled?</x-ui::accordion-trigger>
    <x-ui::accordion-content>Yes. It comes with default styles.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="item-3">
    <x-ui::accordion-trigger>Is it animated?</x-ui::accordion-trigger>
    <x-ui::accordion-content>Yes. It is animated by default.</x-ui::accordion-content>
  </x-ui::accordion-item>
</x-ui::accordion>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="multiple-open-items"
  :title="$c['examples']['multiple-open-items']['title']"
  :description="$c['examples']['multiple-open-items']['description'] ?? null"
  :note="$c['examples']['multiple-open-items']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::accordion type="multiple" :value="['multi-1', 'multi-2']" class="w-full max-w-md">
        <x-ui::accordion-item value="multi-1">
          <x-ui::accordion-trigger>Multiple items open</x-ui::accordion-trigger>
          <x-ui::accordion-content>Several items can stay open at the same time.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="multi-2">
          <x-ui::accordion-trigger>Second item</x-ui::accordion-trigger>
          <x-ui::accordion-content>Independent of the first one.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="multi-3">
          <x-ui::accordion-trigger>Third item</x-ui::accordion-trigger>
          <x-ui::accordion-content>Open or close it without affecting the others.</x-ui::accordion-content>
        </x-ui::accordion-item>
      </x-ui::accordion>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::accordion type="multiple" :value="['multi-1', 'multi-2']" class="w-full max-w-md">
  <x-ui::accordion-item value="multi-1">
    <x-ui::accordion-trigger>Multiple items open</x-ui::accordion-trigger>
    <x-ui::accordion-content>Several items can stay open at the same time.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="multi-2">
    <x-ui::accordion-trigger>Second item</x-ui::accordion-trigger>
    <x-ui::accordion-content>Independent of the first one.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="multi-3">
    <x-ui::accordion-trigger>Third item</x-ui::accordion-trigger>
    <x-ui::accordion-content>Open or close it without affecting the others.</x-ui::accordion-content>
  </x-ui::accordion-item>
</x-ui::accordion>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-trigger-and-non-collapsible-mode"
  :title="$c['examples']['disabled-trigger-and-non-collapsible-mode']['title']"
  :description="$c['examples']['disabled-trigger-and-non-collapsible-mode']['description'] ?? null"
  :note="$c['examples']['disabled-trigger-and-non-collapsible-mode']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid w-full max-w-md gap-6">
        <x-ui::accordion type="single" :collapsible="false" value="locked-1">
          <x-ui::accordion-item value="locked-1">
            <x-ui::accordion-trigger>Pinned item</x-ui::accordion-trigger>
            <x-ui::accordion-content>This item cannot be collapsed on its own while collapsible is false.</x-ui::accordion-content>
          </x-ui::accordion-item>
          <x-ui::accordion-item value="locked-2">
            <x-ui::accordion-trigger>Another item</x-ui::accordion-trigger>
            <x-ui::accordion-content>Selecting this item closes the pinned one.</x-ui::accordion-content>
          </x-ui::accordion-item>
        </x-ui::accordion>
        <x-ui::accordion type="single">
          <x-ui::accordion-item value="disabled-1">
            <x-ui::accordion-trigger disabled>Disabled section</x-ui::accordion-trigger>
            <x-ui::accordion-content>This content cannot be reached because the trigger is disabled.</x-ui::accordion-content>
          </x-ui::accordion-item>
          <x-ui::accordion-item value="disabled-2">
            <x-ui::accordion-trigger>Available section</x-ui::accordion-trigger>
            <x-ui::accordion-content>This section still opens and closes normally.</x-ui::accordion-content>
          </x-ui::accordion-item>
        </x-ui::accordion>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-md gap-6">
  <x-ui::accordion type="single" :collapsible="false" value="locked-1">
    <x-ui::accordion-item value="locked-1">
      <x-ui::accordion-trigger>Pinned item</x-ui::accordion-trigger>
      <x-ui::accordion-content>This item cannot be collapsed on its own while collapsible is false.</x-ui::accordion-content>
    </x-ui::accordion-item>
    <x-ui::accordion-item value="locked-2">
      <x-ui::accordion-trigger>Another item</x-ui::accordion-trigger>
      <x-ui::accordion-content>Selecting this item closes the pinned one.</x-ui::accordion-content>
    </x-ui::accordion-item>
  </x-ui::accordion>
  <x-ui::accordion type="single">
    <x-ui::accordion-item value="disabled-1">
      <x-ui::accordion-trigger disabled>Disabled section</x-ui::accordion-trigger>
      <x-ui::accordion-content>This content cannot be reached because the trigger is disabled.</x-ui::accordion-content>
    </x-ui::accordion-item>
    <x-ui::accordion-item value="disabled-2">
      <x-ui::accordion-trigger>Available section</x-ui::accordion-trigger>
      <x-ui::accordion-content>This section still opens and closes normally.</x-ui::accordion-content>
    </x-ui::accordion-item>
  </x-ui::accordion>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reaction-on-change-and-rich-content"
  :title="$c['examples']['reaction-on-change-and-rich-content']['title']"
  :description="$c['examples']['reaction-on-change-and-rich-content']['description'] ?? null"
  :note="$c['examples']['reaction-on-change-and-rich-content']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-md space-y-3" x-data="{ last: '' }" x-on:ui-accordion-change="last = $event.detail.value.length ? $event.detail.value.join(', ') : 'none'">
        <x-ui::accordion type="multiple" :value="['shipping', 'returns']">
          <x-ui::accordion-item value="shipping">
            <x-ui::accordion-trigger>Shipping</x-ui::accordion-trigger>
            <x-ui::accordion-content>
              <p>Orders are sent within 2 business days.</p>
              <a href="#">Read the delivery guide</a>
            </x-ui::accordion-content>
          </x-ui::accordion-item>
          <x-ui::accordion-item value="returns">
            <x-ui::accordion-trigger>Returns</x-ui::accordion-trigger>
            <x-ui::accordion-content>Items can be returned within 30 days.</x-ui::accordion-content>
          </x-ui::accordion-item>
        </x-ui::accordion>
        <p class="text-xs text-muted-foreground">Open values: <span class="font-mono" x-text="last || 'shipping, returns'"></span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-md space-y-3" x-data="{ last: '' }" x-on:ui-accordion-change="last = $event.detail.value.length ? $event.detail.value.join(', ') : 'none'">
  <x-ui::accordion type="multiple" :value="['shipping', 'returns']">
    <x-ui::accordion-item value="shipping">
      <x-ui::accordion-trigger>Shipping</x-ui::accordion-trigger>
      <x-ui::accordion-content>
        <p>Orders are sent within 2 business days.</p>
        <a href="#">Read the delivery guide</a>
      </x-ui::accordion-content>
    </x-ui::accordion-item>
    <x-ui::accordion-item value="returns">
      <x-ui::accordion-trigger>Returns</x-ui::accordion-trigger>
      <x-ui::accordion-content>Items can be returned within 30 days.</x-ui::accordion-content>
    </x-ui::accordion-item>
  </x-ui::accordion>
  <p class="text-xs text-muted-foreground">Open values: <span class="font-mono" x-text="last || 'shipping, returns'"></span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'accordion',
  'title' => 'x-ui::accordion',
  'props' => [
    ['type', 'string', '\'single\''],
    ['collapsible', 'bool', 'true'],
    ['value', 'string|array|null', 'null'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-accordion-change', '{ value: string[] }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
