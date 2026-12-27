<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Input Group wraps an input or textarea with add-ons: icons, text prefixes and suffixes, keyboard hints and buttons. Add-ons align to the start or end of the row, or to the top and bottom of a block.
  </p>

  <x-playground.example
    title="Leading icon"
    description="Place an Input Group Addon with an icon before the input. The addon is aligned to the start and has no pointer events on the icon, so clicks focus the input."
    note="Clicking a text addon or empty addon space focuses the control automatically. Buttons and links inside the addon keep their own click behavior.">
    <x-slot:preview>
      <x-ui::input-group class="max-w-sm">
        <x-ui::input-group-addon>
          <x-ui::icon name="search" />
        </x-ui::input-group-addon>
        <x-ui::input-group-input placeholder="Search components..." aria-label="Search components" />
      </x-ui::input-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group class="max-w-sm">
  <x-ui::input-group-addon>
    <x-ui::icon name="search" />
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Search components..." aria-label="Search components" />
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Text prefix and suffix"
    description="Use Input Group Text for a protocol prefix, a domain suffix or a unit. The text stays muted and does not shrink."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input-group>
          <x-ui::input-group-addon>
            <x-ui::input-group-text>https://</x-ui::input-group-text>
          </x-ui::input-group-addon>
          <x-ui::input-group-input placeholder="example.com" aria-label="Website address" />
        </x-ui::input-group>
        <x-ui::input-group>
          <x-ui::input-group-input placeholder="username" aria-label="Username" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-text>@example.com</x-ui::input-group-text>
          </x-ui::input-group-addon>
        </x-ui::input-group>
        <x-ui::input-group>
          <x-ui::input-group-input type="number" value="120" aria-label="Amount" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-text>USD</x-ui::input-group-text>
          </x-ui::input-group-addon>
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group>
  <x-ui::input-group-addon>
    <x-ui::input-group-text>https://</x-ui::input-group-text>
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="example.com" aria-label="Website address" />
</x-ui::input-group>

<x-ui::input-group>
  <x-ui::input-group-input placeholder="username" aria-label="Username" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-text>@example.com</x-ui::input-group-text>
  </x-ui::input-group-addon>
</x-ui::input-group>

<x-ui::input-group>
  <x-ui::input-group-input type="number" value="120" aria-label="Amount" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-text>USD</x-ui::input-group-text>
  </x-ui::input-group-addon>
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Keyboard shortcut hint"
    description="Show a shortcut hint on the right side of a search field. Kbd inside the addon gets compact spacing automatically."
    >
    <x-slot:preview>
      <x-ui::input-group class="max-w-sm">
        <x-ui::input-group-addon>
          <x-ui::icon name="search" />
        </x-ui::input-group-addon>
        <x-ui::input-group-input placeholder="Search documentation" aria-label="Search documentation" />
        <x-ui::input-group-addon align="inline-end">
          <x-ui::kbd>⌘</x-ui::kbd>
          <x-ui::kbd>K</x-ui::kbd>
        </x-ui::input-group-addon>
      </x-ui::input-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group class="max-w-sm">
  <x-ui::input-group-addon>
    <x-ui::icon name="search" />
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Search documentation" aria-label="Search documentation" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::kbd>⌘</x-ui::kbd>
    <x-ui::kbd>K</x-ui::kbd>
  </x-ui::input-group-addon>
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Inline button"
    description="Use Input Group Button inside the end addon for actions such as send, clear or voice input. It is a small ghost button by default; give icon-only buttons an aria-label."
    note="Input Group Button extends Button, so it also accepts <code>variant</code>, <code>size</code>, <code>type</code> and <code>href</code>.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input-group>
          <x-ui::input-group-input placeholder="Message" aria-label="Message" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-button aria-label="Send message">
              <x-ui::icon name="arrow-up" />
            </x-ui::input-group-button>
          </x-ui::input-group-addon>
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group>
  <x-ui::input-group-input placeholder="Message" aria-label="Message" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-button aria-label="Send message">
      <x-ui::icon name="arrow-up" />
    </x-ui::input-group-button>
  </x-ui::input-group-addon>
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Textarea with live counter"
    description="For multi-line content use Input Group Textarea and a block-end addon. The addon sits under the textarea and can hold a counter and a send button."
    note="Clicking the block-end addon text focuses the textarea. The counter updates with <code>x-model</code>.">
    <x-slot:preview>
      <div class="max-w-sm" x-data="{ text: '' }">
        <x-ui::input-group>
          <x-ui::input-group-textarea x-model="text" maxlength="200" rows="3" placeholder="Write a message..." aria-label="Message"></x-ui::input-group-textarea>
          <x-ui::input-group-addon align="block-end">
            <x-ui::input-group-text><span x-text="text.length">0</span> / 200</x-ui::input-group-text>
            <x-ui::input-group-button class="ml-auto" aria-label="Send message">
              <x-ui::icon name="arrow-up" />
            </x-ui::input-group-button>
          </x-ui::input-group-addon>
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-sm" x-data="{ text: '' }">
  <x-ui::input-group>
    <x-ui::input-group-textarea x-model="text" maxlength="200" rows="3" placeholder="Write a message..." aria-label="Message"></x-ui::input-group-textarea>
    <x-ui::input-group-addon align="block-end">
      <x-ui::input-group-text><span x-text="text.length">0</span> / 200</x-ui::input-group-text>
      <x-ui::input-group-button class="ml-auto" aria-label="Send message">
        <x-ui::icon name="arrow-up" />
      </x-ui::input-group-button>
    </x-ui::input-group-addon>
  </x-ui::input-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Block-start addon"
    description="Use align=&quot;block-start&quot; to place a label or a hint above the input inside the same border. This is useful for inline cards and command inputs."
    >
    <x-slot:preview>
      <x-ui::input-group class="max-w-sm">
        <x-ui::input-group-addon align="block-start">
          <x-ui::input-group-text>Payment details</x-ui::input-group-text>
        </x-ui::input-group-addon>
        <x-ui::input-group-input placeholder="Card number" aria-label="Card number" />
      </x-ui::input-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group class="max-w-sm">
  <x-ui::input-group-addon align="block-start">
    <x-ui::input-group-text>Payment details</x-ui::input-group-text>
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Card number" aria-label="Card number" />
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Invalid and disabled"
    description="Put aria-invalid=&quot;true&quot; on the control and the whole group shows the destructive ring. The disabled input dims its addons as well."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::input-group>
          <x-ui::input-group-input placeholder="you@example.com" aria-invalid="true" aria-label="Invalid email" />
          <x-ui::input-group-addon align="inline-end">
            <x-ui::input-group-text>Error</x-ui::input-group-text>
          </x-ui::input-group-addon>
        </x-ui::input-group>
        <x-ui::input-group>
          <x-ui::input-group-addon>
            <x-ui::input-group-text>https://</x-ui::input-group-text>
          </x-ui::input-group-addon>
          <x-ui::input-group-input placeholder="Disabled input" disabled aria-label="Disabled website address" />
        </x-ui::input-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::input-group>
  <x-ui::input-group-input placeholder="you@example.com" aria-invalid="true" aria-label="Invalid email" />
  <x-ui::input-group-addon align="inline-end">
    <x-ui::input-group-text>Error</x-ui::input-group-text>
  </x-ui::input-group-addon>
</x-ui::input-group>

<x-ui::input-group>
  <x-ui::input-group-addon>
    <x-ui::input-group-text>https://</x-ui::input-group-text>
  </x-ui::input-group-addon>
  <x-ui::input-group-input placeholder="Disabled input" disabled aria-label="Disabled website address" />
</x-ui::input-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::input-group',
    'description' => 'renders a bordered group that contains one input or textarea and its addons.',
    'props' => [
      ['class', 'string', '—', 'Merged with the base classes. Width is controlled by classes such as w-full or max-w-sm.'],
      ['other attributes', 'attributes', '—', 'Passed to the root div (role="group").'],
    ],
    'slots' => [
      ['default', 'Input Group Input or Textarea plus Input Group Addon elements.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::input-group-input</code> — input control; prop <code>type</code> (default <code>text</code>).</li>
        <li><code>x-ui::input-group-textarea</code> — textarea control.</li>
        <li><code>x-ui::input-group-addon</code> — wrapper for icons, text or buttons; prop <code>align</code>: <code>inline-start</code> (default), <code>inline-end</code>, <code>block-start</code>, <code>block-end</code>. A click on non-interactive content focuses the control.</li>
        <li><code>x-ui::input-group-text</code> — muted prefix, suffix, label or counter.</li>
        <li><code>x-ui::input-group-button</code> — extends Button with defaults <code>variant=&quot;ghost&quot;</code> and <code>size=&quot;xs&quot;</code>; also supports <code>href</code> and <code>as=&quot;a&quot;</code>.</li>
      </ul>
      <p class="mt-2">Alpine data <code>uiInputGroupAddon</code> handles the addon click focus. There are no custom events. The group height is driven by the control (<code>h-8</code>), and textarea groups grow with content.</p>',
  ])
</div>
