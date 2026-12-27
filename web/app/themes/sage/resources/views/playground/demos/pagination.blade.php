<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Pagination shows page links below a list, table or search result. Use it when content is split across pages so users can jump to a page or move to the previous and next one. The component is plain links with no JavaScript: the application decides which page is active and where each link points.
  </p>

  <x-playground.example
    title="Basic pagination"
    description="Put Pagination Content inside Pagination. Wrap each link in Pagination Item and mark the current page with is-active on Pagination Link."
    note="Pagination renders nav with aria-label=&quot;pagination&quot;. The active link gets aria-current=&quot;page&quot; and data-active=&quot;true&quot;. Previous and Next are icon links with aria-labels; their text labels are hidden on small screens.">
    <x-slot:preview>
      <x-ui::pagination>
        <x-ui::pagination-content>
          <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">3</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
        </x-ui::pagination-content>
      </x-ui::pagination>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::pagination>
  <x-ui::pagination-content>
    <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">3</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
  </x-ui::pagination-content>
</x-ui::pagination>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom labels and wider links"
    description="Previous and Next accept a text prop to change their labels. Pagination Link is an icon-sized square by default; pass size=&quot;default&quot; (or any value other than icon) for a wider link with horizontal padding, or put text inside the slot."
    note="Previous/Next labels are hidden below the sm breakpoint to save space. Both props keep their default text &quot;Previous&quot; and &quot;Next&quot;.">
    <x-slot:preview>
      <x-ui::pagination>
        <x-ui::pagination-content>
          <x-ui::pagination-item><x-ui::pagination-previous href="#" text="Back" /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">1</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">3</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">12</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-next href="#" text="Forward" /></x-ui::pagination-item>
        </x-ui::pagination-content>
      </x-ui::pagination>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::pagination>
  <x-ui::pagination-content>
    <x-ui::pagination-item><x-ui::pagination-previous href="#" text="Back" /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">1</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default" :is-active="true">2</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">3</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" size="default">12</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-next href="#" text="Forward" /></x-ui::pagination-item>
  </x-ui::pagination-content>
</x-ui::pagination>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Many pages and current page styling"
    description="Combine ellipses on both sides of the visible page range. is-active is the only visual state of a link: it adds a border and background while inactive links stay transparent until hover."
    note="To make a link unavailable, omit it or render a span instead of an anchor. Pagination does not disable links by itself: pass aria-disabled=&quot;true&quot; and tabindex=&quot;-1&quot; when a link must be skipped.">
    <x-slot:preview>
      <x-ui::pagination>
        <x-ui::pagination-content>
          <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">9</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">10</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">11</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-link href="#">20</x-ui::pagination-link></x-ui::pagination-item>
          <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
        </x-ui::pagination-content>
      </x-ui::pagination>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::pagination>
  <x-ui::pagination-content>
    <x-ui::pagination-item><x-ui::pagination-previous href="#" /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">1</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">9</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#" :is-active="true">10</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">11</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-ellipsis /></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-link href="#">20</x-ui::pagination-link></x-ui::pagination-item>
    <x-ui::pagination-item><x-ui::pagination-next href="#" /></x-ui::pagination-item>
  </x-ui::pagination-content>
</x-ui::pagination>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::pagination',
    'description' => 'renders a centered navigation landmark for page links.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root nav element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Pagination Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::pagination-content</code> — flex row with gap that holds the items (can add your own classes, for example <code>flex-wrap</code>).</li>
        <li><code>x-ui::pagination-item</code> — list item wrapper.</li>
        <li><code>x-ui::pagination-link</code> — anchor; props <code>href</code> (default <code>#</code>), <code>is-active</code> (bool, adds <code>aria-current=&quot;page&quot;</code> and <code>data-active</code>) and <code>size</code> (<code>icon</code> default gives a square 2rem link; any other value uses horizontal padding for wider links).</li>
        <li><code>x-ui::pagination-previous</code> — previous link with chevron-left; props <code>href</code> and <code>text</code> (default <code>Previous</code>, hidden below <code>sm</code>); has <code>aria-label=&quot;Go to previous page&quot;</code>.</li>
        <li><code>x-ui::pagination-next</code> — next link with chevron-right; props <code>href</code> and <code>text</code> (default <code>Next</code>); has <code>aria-label=&quot;Go to next page&quot;</code>.</li>
        <li><code>x-ui::pagination-ellipsis</code> — decorative more icon with an <code>sr-only</code> label; not focusable.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: links are native anchors and work with Tab and Enter. Pagination has <code>role=&quot;navigation&quot;</code> and <code>aria-label=&quot;pagination&quot;</code>; Previous/Next add their own aria-labels. Limitations: there is no built-in page state, data fetching or disabled link prop; compute the links and <code>is-active</code> in your Blade template. To disable a link, set <code>aria-disabled=&quot;true&quot;</code> and <code>tabindex=&quot;-1&quot;</code> yourself. The active page and hover/focus styles rely on the existing button tokens.</p>',
  ])
</div>
