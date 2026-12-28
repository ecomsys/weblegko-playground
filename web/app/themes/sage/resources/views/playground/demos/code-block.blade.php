@php
$c = app(\App\Content\ContentRepository::class)->demo('code-block')
@endphp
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
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="code-with-line-numbers-and-copy-button"
  :title="$c['examples']['code-with-line-numbers-and-copy-button']['title']"
  :description="$c['examples']['code-with-line-numbers-and-copy-button']['description'] ?? null"
  :note="$c['examples']['code-with-line-numbers-and-copy-button']['note'] ?? null"
>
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
  id="wrapped-terminal-output"
  :title="$c['examples']['wrapped-terminal-output']['title']"
  :description="$c['examples']['wrapped-terminal-output']['description'] ?? null"
  :note="$c['examples']['wrapped-terminal-output']['note'] ?? null"
>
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
  id="manual-lines-and-diff"
  :title="$c['examples']['manual-lines-and-diff']['title']"
  :description="$c['examples']['manual-lines-and-diff']['description'] ?? null"
  :note="$c['examples']['manual-lines-and-diff']['note'] ?? null"
>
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
  'demo' => 'code-block',
  'title' => 'x-ui::code-block',
  'props' => [
    ['variant', 'string', 'default'],
    ['size', 'string', 'default'],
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
