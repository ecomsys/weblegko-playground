@php
  $code = <<<'CODE'
function greet(string $name): string
{
    return "Hello, {$name}!";
}
CODE;
  $terminal = <<<'CODE'
$ composer install
Packages: +14
Done in 2.8s
CODE;
@endphp

<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Code Block displays source code or terminal output with optional line numbers, wrapping, copying and a header or footer. Use it for documentation, logs and previews. It is a styled container with a focusable scroll area; syntax highlighting is not included, so code is rendered as plain text.
  </p>

  <x-playground.example
    title="Code with line numbers and copy button"
    description="Pass code to Code Block Content with line-numbers. The copy button copies the provided value and shows a copied state. A header can hold a title and actions."
    note="Code Block Content is focusable with tabindex=0 and scrolls horizontally when content is wide. The copy button uses Alpine state and resets after a short delay.">
    <x-slot:preview>
      <x-ui::code-block>
        <x-ui::code-block-header>
          <x-ui::code-block-title>
            <x-ui::icon name="box" />
            example.php
          </x-ui::code-block-title>
          <x-ui::code-block-actions>
            <x-ui::code-block-copy-button :value="$code" />
          </x-ui::code-block-actions>
        </x-ui::code-block-header>
        <x-ui::code-block-content :code="$code" :line-numbers="true" />
      </x-ui::code-block>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::code-block>
  <x-ui::code-block-header>
    <x-ui::code-block-title>
      <x-ui::icon name="box" />
      example.php
    </x-ui::code-block-title>
    <x-ui::code-block-actions>
      <x-ui::code-block-copy-button :value="$code" />
    </x-ui::code-block-actions>
  </x-ui::code-block-header>
  <x-ui::code-block-content :code="$code" :line-numbers="true" />
</x-ui::code-block>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Wrapped terminal output"
    description="Use wrap on Code Block Content to wrap long lines instead of scrolling. The actions can be placed directly in Code Block and appear on hover or focus."
    note="Code Block Actions is absolutely positioned in the top-right when used directly inside Code Block. It becomes visible on hover, focus-within and on coarse pointers.">
    <x-slot:preview>
      <x-ui::code-block>
        <x-ui::code-block-header>
          <x-ui::code-block-title>Terminal</x-ui::code-block-title>
          <x-ui::code-block-actions>
            <x-ui::code-block-copy-button :value="$terminal" />
          </x-ui::code-block-actions>
        </x-ui::code-block-header>
        <x-ui::code-block-content :code="$terminal" wrap />
      </x-ui::code-block>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::code-block>
  <x-ui::code-block-header>
    <x-ui::code-block-title>Terminal</x-ui::code-block-title>
    <x-ui::code-block-actions>
      <x-ui::code-block-copy-button :value="$terminal" />
    </x-ui::code-block-actions>
  </x-ui::code-block-header>
  <x-ui::code-block-content :code="$terminal" wrap />
</x-ui::code-block>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Manual lines and diff"
    description="Without code, Code Block Content renders its slot. Code Block Line can mark added, removed or highlighted lines, and variant changes the colour. The copy button can also be used alone with a value."
    note="Line numbers are not generated for manual Code Block Line content; use the code prop or add your own numbers. Code Block supports default and destructive variants.">
    <x-slot:preview>
      <div class="grid gap-6">
        <x-ui::code-block>
          <x-ui::code-block-content>
            <x-ui::code-block-line>@@ -1,3 +1,4 @@</x-ui::code-block-line>
            <x-ui::code-block-line>function total(int $a, int $b): int</x-ui::code-block-line>
            <x-ui::code-block-line> {</x-ui::code-block-line>
            <x-ui::code-block-line variant="removed">-    return $a - $b;</x-ui::code-block-line>
            <x-ui::code-block-line variant="added">+    return $a + $b;</x-ui::code-block-line>
            <x-ui::code-block-line variant="highlighted"> }</x-ui::code-block-line>
          </x-ui::code-block-content>
        </x-ui::code-block>

        <x-ui::code-block variant="destructive" size="sm">
          <x-ui::code-block-header>
            <x-ui::code-block-title>Error output</x-ui::code-block-title>
            <x-ui::code-block-actions>
              <x-ui::code-block-copy-button value="Fatal error: Uncaught TypeError" />
            </x-ui::code-block-actions>
          </x-ui::code-block-header>
          <x-ui::code-block-content code="Fatal error: Uncaught TypeError" />
        </x-ui::code-block>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-6">
  <x-ui::code-block>
    <x-ui::code-block-content>
      <x-ui::code-block-line>@@ -1,3 +1,4 @@</x-ui::code-block-line>
      <x-ui::code-block-line>function total(int $a, int $b): int</x-ui::code-block-line>
      <x-ui::code-block-line> {</x-ui::code-block-line>
      <x-ui::code-block-line variant="removed">-    return $a - $b;</x-ui::code-block-line>
      <x-ui::code-block-line variant="added">+    return $a + $b;</x-ui::code-block-line>
      <x-ui::code-block-line variant="highlighted"> }</x-ui::code-block-line>
    </x-ui::code-block-content>
  </x-ui::code-block>

  <x-ui::code-block variant="destructive" size="sm">
    <x-ui::code-block-header>
      <x-ui::code-block-title>Error output</x-ui::code-block-title>
      <x-ui::code-block-actions>
        <x-ui::code-block-copy-button value="Fatal error: Uncaught TypeError" />
      </x-ui::code-block-actions>
    </x-ui::code-block-header>
    <x-ui::code-block-content code="Fatal error: Uncaught TypeError" />
  </x-ui::code-block>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::code-block',
    'description' => 'styled container for code, logs and terminal output.',
    'props' => [
      ['variant', 'string', "default", "default (bordered surface) or destructive (destructive border/text)."],
      ['size', 'string', "default", "default or sm. sm uses smaller padding and text-xs."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Code Block Header, Content, Footer and Actions.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::code-block-header</code> — top row for title and actions; adds padding and spacing. <code>x-ui::code-block-title</code> — truncated title with icon support. <code>x-ui::code-block-actions</code> — action cluster; absolutely positioned top-right when placed directly in Code Block.</li>
        <li><code>x-ui::code-block-content</code> — focusable <code>pre</code> with <code>tabindex=0</code>; props <code>code</code> (string|null), <code>wrap</code> (bool, wraps long lines), <code>line-numbers</code> (bool), <code>start-line</code> (int, default 1). Renders lines with <code>counter-increment</code> when line numbers are enabled; otherwise renders raw code or slot.</li>
        <li><code>x-ui::code-block-line</code> — manual line; prop <code>variant</code> default, added, removed or highlighted. <code>x-ui::code-block-copy-button</code> — button with Alpine <code>uiCopyButton</code>; prop <code>value</code> (string|null) is copied; shows copied state and resets after 2s.</li>
        <li><code>x-ui::code-block-footer</code> — bottom row for metadata or actions.</li>
      </ul>
      <p class="mt-2">A11y: Code Block Content is a focusable <code>pre</code> with <code>dir=&quot;ltr&quot;</code>, so keyboard users can scroll it. The copy button has <code>aria-label</code> that changes to Copied and an <code>aria-live</code> sr-only span. Code is plain text, not syntax-highlighted; if you add highlighting, keep code semantics and contrast. The component has no events beyond copying.</p>
      <p class="mt-2">Limitations: no syntax highlighting, language detection, folding or selection API. Copy button only copies its <code>value</code>; if you omit it, nothing is copied. Actions are hidden until hover/focus unless on a coarse pointer. Manual lines do not get automatic line numbers. Code Block is inline layout and is not portaled; its overflow is clipped by the root.</p>',
  ])
</div>
