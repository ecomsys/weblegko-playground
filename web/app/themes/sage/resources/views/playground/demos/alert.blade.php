<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Alert shows an important message inline, inside the flow of the page. Use it to warn about a problem, confirm an outcome or announce a change that the user should read before continuing. Compose it from Alert, Alert Title, Alert Description and Alert Action. The variant switches between default and destructive, and an icon placed as a direct child automatically joins the title and description in a two-column grid.
  </p>

  <x-playground.example
    title="Variants"
    description="Alert supports two variants: default for neutral or informational messages and destructive for errors and blocking warnings. Any other value falls back to the default style."
    note="Use destructive only for problems that block the next step. For ordinary information, use the default variant.">
    <x-slot:preview>
      <div class="grid max-w-xl gap-4">
        <x-ui::alert>
          <x-ui::icon name="info" />
          <x-ui::alert-title>Default alert</x-ui::alert-title>
          <x-ui::alert-description>This is the default variant. It uses the card surface and foreground text colour.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert variant="destructive">
          <x-ui::icon name="alert-circle" />
          <x-ui::alert-title>Destructive alert</x-ui::alert-title>
          <x-ui::alert-description>This variant is for errors and blocking warnings. The title, description and icon use the destructive colour.</x-ui::alert-description>
        </x-ui::alert>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert>
  <x-ui::icon name="info" />
  <x-ui::alert-title>Default alert</x-ui::alert-title>
  <x-ui::alert-description>This is the default variant. It uses the card surface and foreground text colour.</x-ui::alert-description>
</x-ui::alert>

<x-ui::alert variant="destructive">
  <x-ui::icon name="alert-circle" />
  <x-ui::alert-title>Destructive alert</x-ui::alert-title>
  <x-ui::alert-description>This variant is for errors and blocking warnings. The title, description and icon use the destructive colour.</x-ui::alert-description>
</x-ui::alert>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Dismissible alert"
    description="Set dismissible to render a close button with a Lucide X icon in the top-right corner. The button has aria-label=&quot;Close alert&quot;, a 32 px hit area and keyboard focus styles. Clicking it hides the alert and dispatches ui-alert-dismiss."
    note="The close button is rendered only when dismissible is true. It closes only its own Alert. The parent can listen to ui-alert-dismiss and remove the alert from the DOM; otherwise the hidden alert stays mounted.">
    <x-slot:preview>
      <div class="max-w-xl" x-data="{ shown: true }">
        <template x-if="shown">
          <x-ui::alert dismissible x-on:ui-alert-dismiss="shown = false">
            <x-ui::icon name="bell" />
            <x-ui::alert-title>Heads up!</x-ui::alert-title>
            <x-ui::alert-description>You can add components to your app using the CLI.</x-ui::alert-description>
          </x-ui::alert>
        </template>
        <x-ui::button variant="outline" size="sm" class="mt-3" x-show="!shown" x-on:click="shown = true">Show alert again</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ shown: true }">
  <template x-if="shown">
    <x-ui::alert dismissible x-on:ui-alert-dismiss="shown = false">
      <x-ui::icon name="bell" />
      <x-ui::alert-title>Heads up!</x-ui::alert-title>
      <x-ui::alert-description>You can add components to your app using the CLI.</x-ui::alert-description>
    </x-ui::alert>
  </template>
  <x-ui::button variant="outline" size="sm" x-show="!shown" x-on:click="shown = true">Show alert again</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Multiple independent alerts"
    description="Each Alert keeps its own open state. Close one alert and the others stay visible. The reset button shows all alerts again."
    note="Use a separate boolean for each alert, or remove the alert from the DOM in the ui-alert-dismiss handler.">
    <x-slot:preview>
      <div class="grid gap-3 max-w-xl" x-data="{ info: true, success: true, error: true, reset() { this.info = true; this.success = true; this.error = true; } }">
        <template x-if="info">
          <x-ui::alert dismissible x-on:ui-alert-dismiss="info = false">
            <x-ui::icon name="info" />
            <x-ui::alert-title>Information</x-ui::alert-title>
            <x-ui::alert-description>This alert can be closed independently.</x-ui::alert-description>
          </x-ui::alert>
        </template>

        <template x-if="success">
          <x-ui::alert dismissible x-on:ui-alert-dismiss="success = false">
            <x-ui::icon name="check" />
            <x-ui::alert-title>Success</x-ui::alert-title>
            <x-ui::alert-description>This alert can also be closed independently.</x-ui::alert-description>
          </x-ui::alert>
        </template>

        <template x-if="error">
          <x-ui::alert variant="destructive" dismissible x-on:ui-alert-dismiss="error = false">
            <x-ui::icon name="alert-circle" />
            <x-ui::alert-title>Error</x-ui::alert-title>
            <x-ui::alert-description>This destructive alert can be closed independently too.</x-ui::alert-description>
          </x-ui::alert>
        </template>

        <x-ui::button variant="outline" size="sm" x-show="!info || !success || !error" x-on:click="reset()">Show all alerts again</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ info: true, success: true, error: true, reset() { this.info = true; this.success = true; this.error = true; } }">
  <template x-if="info">
    <x-ui::alert dismissible x-on:ui-alert-dismiss="info = false">
      <x-ui::icon name="info" />
      <x-ui::alert-title>Information</x-ui::alert-title>
      <x-ui::alert-description>This alert can be closed independently.</x-ui::alert-description>
    </x-ui::alert>
  </template>

  <template x-if="success">
    <x-ui::alert dismissible x-on:ui-alert-dismiss="success = false">
      <x-ui::icon name="check" />
      <x-ui::alert-title>Success</x-ui::alert-title>
      <x-ui::alert-description>This alert can also be closed independently.</x-ui::alert-description>
    </x-ui::alert>
  </template>

  <template x-if="error">
    <x-ui::alert variant="destructive" dismissible x-on:ui-alert-dismiss="error = false">
      <x-ui::icon name="alert-circle" />
      <x-ui::alert-title>Error</x-ui::alert-title>
      <x-ui::alert-description>This destructive alert can be closed independently too.</x-ui::alert-description>
    </x-ui::alert>
  </template>

  <x-ui::button variant="outline" size="sm" x-show="!info || !success || !error" x-on:click="reset()">Show all alerts again</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Dynamic content"
    description="Switch between alert states with buttons. Each state keeps its own icon, variant and text."
    note="Alert does not re-render itself from PHP after the first request; use Alpine state to show the right alert.">
    <x-slot:preview>
      <div class="grid gap-4 max-w-xl" x-data="{ mode: 'info' }">
        <div class="flex flex-wrap gap-2">
          <x-ui::button variant="outline" size="sm" x-on:click="mode = 'info'">Informational</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="mode = 'success'">Success</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="mode = 'warning'">Warning</x-ui::button>
          <x-ui::button variant="destructive" size="sm" x-on:click="mode = 'error'">Error</x-ui::button>
        </div>

        <x-ui::alert x-show="mode === 'info'">
          <x-ui::icon name="info" />
          <x-ui::alert-title>Information</x-ui::alert-title>
          <x-ui::alert-description>There is a new version of the application available.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert x-show="mode === 'success'">
          <x-ui::icon name="check" />
          <x-ui::alert-title>Success</x-ui::alert-title>
          <x-ui::alert-description>Your changes were saved successfully.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert x-show="mode === 'warning'">
          <x-ui::icon name="triangle-alert" />
          <x-ui::alert-title>Warning</x-ui::alert-title>
          <x-ui::alert-description>Your storage is almost full. Free some space soon.</x-ui::alert-description>
        </x-ui::alert>

        <x-ui::alert variant="destructive" x-show="mode === 'error'">
          <x-ui::icon name="alert-circle" />
          <x-ui::alert-title>Error</x-ui::alert-title>
          <x-ui::alert-description>Your session has expired. Please log in again.</x-ui::alert-description>
        </x-ui::alert>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ mode: 'info' }">
  <div class="flex flex-wrap gap-2">
    <x-ui::button variant="outline" size="sm" x-on:click="mode = 'info'">Informational</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="mode = 'success'">Success</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="mode = 'warning'">Warning</x-ui::button>
    <x-ui::button variant="destructive" size="sm" x-on:click="mode = 'error'">Error</x-ui::button>
  </div>

  <x-ui::alert x-show="mode === 'info'">
    <x-ui::icon name="info" />
    <x-ui::alert-title>Information</x-ui::alert-title>
    <x-ui::alert-description>There is a new version of the application available.</x-ui::alert-description>
  </x-ui::alert>

  <x-ui::alert x-show="mode === 'success'">
    <x-ui::icon name="check" />
    <x-ui::alert-title>Success</x-ui::alert-title>
    <x-ui::alert-description>Your changes were saved successfully.</x-ui::alert-description>
  </x-ui::alert>

  <x-ui::alert x-show="mode === 'warning'">
    <x-ui::icon name="triangle-alert" />
    <x-ui::alert-title>Warning</x-ui::alert-title>
    <x-ui::alert-description>Your storage is almost full. Free some space soon.</x-ui::alert-description>
  </x-ui::alert>

  <x-ui::alert variant="destructive" x-show="mode === 'error'">
    <x-ui::icon name="alert-circle" />
    <x-ui::alert-title>Error</x-ui::alert-title>
    <x-ui::alert-description>Your session has expired. Please log in again.</x-ui::alert-description>
  </x-ui::alert>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Practical scenarios"
    description="Common feedback patterns: a successful save, a failed save, a confirmation request and an important informational notice."
    note="Use Alert Action for a small button or link. Alert adds right padding automatically when an action is present.">
    <x-slot:preview>
      <div class="grid gap-4 max-w-xl">
        <x-ui::alert>
          <x-ui::icon name="check" />
          <x-ui::alert-title>Changes saved</x-ui::alert-title>
          <x-ui::alert-description>Your profile was updated successfully.</x-ui::alert-description>
          <x-ui::alert-action><x-ui::button size="sm" variant="outline">View</x-ui::button></x-ui::alert-action>
        </x-ui::alert>

        <x-ui::alert variant="destructive">
          <x-ui::icon name="alert-circle" />
          <x-ui::alert-title>Could not save changes</x-ui::alert-title>
          <x-ui::alert-description>Check your connection and try again.</x-ui::alert-description>
          <x-ui::alert-action><x-ui::button size="sm" variant="outline">Retry</x-ui::button></x-ui::alert-action>
        </x-ui::alert>

        <x-ui::alert>
          <x-ui::icon name="triangle-alert" />
          <x-ui::alert-title>Confirm this action</x-ui::alert-title>
          <x-ui::alert-description>Deleting this item cannot be undone. Continue only if you are sure.</x-ui::alert-description>
          <x-ui::alert-action>
            <div class="flex gap-2">
              <x-ui::button size="sm" variant="outline">Cancel</x-ui::button>
              <x-ui::button size="sm" variant="destructive">Delete</x-ui::button>
            </div>
          </x-ui::alert-action>
        </x-ui::alert>

        <x-ui::alert>
          <x-ui::icon name="info" />
          <x-ui::alert-title>Important information</x-ui::alert-title>
          <x-ui::alert-description>Scheduled maintenance will take place on Sunday from 02:00 to 04:00. Read the <a href="#alert-demo">maintenance notes</a> for details.</x-ui::alert-description>
        </x-ui::alert>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert>
  <x-ui::icon name="check" />
  <x-ui::alert-title>Changes saved</x-ui::alert-title>
  <x-ui::alert-description>Your profile was updated successfully.</x-ui::alert-description>
  <x-ui::alert-action><x-ui::button size="sm" variant="outline">View</x-ui::button></x-ui::alert-action>
</x-ui::alert>

<x-ui::alert variant="destructive">
  <x-ui::icon name="alert-circle" />
  <x-ui::alert-title>Could not save changes</x-ui::alert-title>
  <x-ui::alert-description>Check your connection and try again.</x-ui::alert-description>
  <x-ui::alert-action><x-ui::button size="sm" variant="outline">Retry</x-ui::button></x-ui::alert-action>
</x-ui::alert>

<x-ui::alert>
  <x-ui::icon name="triangle-alert" />
  <x-ui::alert-title>Confirm this action</x-ui::alert-title>
  <x-ui::alert-description>Deleting this item cannot be undone. Continue only if you are sure.</x-ui::alert-description>
  <x-ui::alert-action>
    <div class="flex gap-2">
      <x-ui::button size="sm" variant="outline">Cancel</x-ui::button>
      <x-ui::button size="sm" variant="destructive">Delete</x-ui::button>
    </div>
  </x-ui::alert-action>
</x-ui::alert>

<x-ui::alert>
  <x-ui::icon name="info" />
  <x-ui::alert-title>Important information</x-ui::alert-title>
  <x-ui::alert-description>Scheduled maintenance will take place on Sunday from 02:00 to 04:00. Read the <a href="#alert-demo">maintenance notes</a> for details.</x-ui::alert-description>
</x-ui::alert>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::alert',
    'description' => 'inline message block for important feedback.',
    'props' => [
      ['variant', 'string', "default", "default or destructive. Any other value falls back to the default style. Affects visuals: yes (colours)."],
      ['dismissible', 'bool', 'false', 'When true, renders a close button with a Lucide X icon in the top-right corner. The button has aria-label=&quot;Close alert&quot;, a 32 px hit area and keyboard focus styles. Clicking it hides the alert and dispatches ui-alert-dismiss. Affects visuals: yes (button).'],
      ['class', 'string', '—', 'Merged with the root classes through Tailwind Merge. Affects visuals: yes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element. Affects visuals only if the attribute is styled with CSS.'],
    ],
    'events' => [
      ['ui-alert-dismiss', '{ open: false }', 'Dispatched by uiAlert when the close button is clicked. Bubbles, so a parent can remove the alert from the DOM.'],
      ['ui-alert-change', '{ open: boolean }', 'Dispatched by uiAlert when open changes. Bubbles.'],
    ],
    'slots' => [
      ['default', 'Optional icon, Alert Title, Alert Description and Alert Action.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::alert-title</code> — semibold title; <code>data-slot=&quot;alert-title&quot;</code>. With an icon it is placed in column two; links inside are underlined on hover.</li>
        <li><code>x-ui::alert-description</code> — muted description; <code>data-slot=&quot;alert-description&quot;</code>. Text uses <code>text-balance</code> and <code>md:text-pretty</code>, supports multiple paragraphs with spacing, and underlines links. In the destructive variant it uses <code>text-destructive/90</code>.</li>
        <li><code>x-ui::alert-action</code> — absolute top-right slot for a small button or link; adds right padding to Alert (<code>pr-18</code>) while present. Positioned visually, not part of the grid.</li>
        <li>Icon — place any SVG (for example <code>x-ui::icon</code>) as a direct child of Alert to enable the two-column grid; its size defaults to <code>size-4</code> unless a size class is given, and it spans both text rows.</li>
      </ul>
      <p class="mt-2">A11y and behavior: Alert always has <code>role=&quot;alert&quot;</code> and <code>data-slot=&quot;alert&quot;</code>. There is no prop to change the role or hide it from assistive technology. Browsers and screen readers may announce any alert present on page load, so alerts should represent content that just appeared or is urgent; for static informational boxes use Card instead. Title and description are plain divs, not headings — wrap the alert in a section with your own heading when it needs to appear in the document outline. Interactive elements inside are regular buttons/links with their own focus and keyboard behavior.</p>
      <p class="mt-2">Dismiss behavior: when <code>dismissible</code> is true, Alert adds <code>x-data=&quot;uiAlert()&quot;</code> and <code>x-show=&quot;open&quot;</code> and renders a close button. The button calls <code>dismiss()</code>, sets <code>open</code> to false and dispatches <code>ui-alert-dismiss</code>. The alert is hidden with <code>display: none</code>. Use <code>x-on:ui-alert-dismiss</code> on a parent to remove it from the DOM. Without <code>dismissible</code>, Alert is static markup and has no JavaScript state.</p>
      <p class="mt-2">Limitations: only two variants (default, destructive); there is no success or warning colour variant. Alert Action is always absolutely positioned at the top-right and is not placed in the grid, so long actions may overlap multi-line titles at small widths. Alert does not animate in or out. Icons inside nested elements do not trigger the grid because the selector targets direct children only.</p>',
  ])
</div>