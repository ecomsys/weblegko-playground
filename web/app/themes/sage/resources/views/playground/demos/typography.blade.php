<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Typography is a style guide, not a component. Weblegko UI has no Typography component; use Tailwind utilities and theme tokens to build headings, paragraphs, lists, quotes and code. The examples below show the recommended scale and the tokens that adapt to light and dark themes.
  </p>

  <x-playground.example
    title="Heading and paragraph scale"
    description="Use font-heading for headings, tracking-tight for large titles and text-muted-foreground for secondary text. Keep sizes in rem-based Tailwind utilities so they follow the root font size."
    note="This page is documentation only. There is no x-ui::typography component; the classes are standard Tailwind utilities.">
    <x-slot:preview>
      <div class="max-w-2xl space-y-4">
        <div class="space-y-2">
          <h1 class="font-heading text-4xl font-bold tracking-tight text-balance">Taxing Laughter: The Joke Tax Chronicles</h1>
          <p class="text-xl text-muted-foreground text-pretty">A short overview of the typography styles used across Weblegko UI pages.</p>
        </div>
        <h2 class="font-heading text-3xl font-semibold tracking-tight">Heading 2</h2>
        <h3 class="font-heading text-2xl font-semibold tracking-tight">Heading 3</h3>
        <h4 class="font-heading text-xl font-semibold tracking-tight">Heading 4</h4>
        <p class="leading-7">Once upon a time, in a far-off land, there was a kingdom that lived in constant fear of <strong>the Joke Tax</strong>. The king had a simple rule: every joke told in public would be taxed.</p>
        <p class="leading-7 text-muted-foreground">This is a muted paragraph for secondary information.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-2xl space-y-4">
  <div class="space-y-2">
    <h1 class="font-heading text-4xl font-bold tracking-tight text-balance">Taxing Laughter: The Joke Tax Chronicles</h1>
    <p class="text-xl text-muted-foreground text-pretty">A short overview of the typography styles used across Weblegko UI pages.</p>
  </div>
  <h2 class="font-heading text-3xl font-semibold tracking-tight">Heading 2</h2>
  <h3 class="font-heading text-2xl font-semibold tracking-tight">Heading 3</h3>
  <h4 class="font-heading text-xl font-semibold tracking-tight">Heading 4</h4>
  <p class="leading-7">Once upon a time, in a far-off land, there was a kingdom that lived in constant fear of <strong>the Joke Tax</strong>. The king had a simple rule: every joke told in public would be taxed.</p>
  <p class="leading-7 text-muted-foreground">This is a muted paragraph for secondary information.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Quotes, lists and inline code"
    description="Use border and padding for blockquotes, list-disc or list-decimal for lists and rounded muted backgrounds for inline code. Links should use font-medium with underline and underline-offset."
    note="Semantic HTML matters more than the class names: use h1-h6, p, ul, ol, blockquote and code in the right order.">
    <x-slot:preview>
      <div class="max-w-2xl space-y-4">
        <blockquote class="border-l-2 border-border pl-4 text-sm italic text-muted-foreground">“Every joke is a tiny revolution.” — The Joke Tax Chronicles</blockquote>
        <ul class="list-disc space-y-1 pl-5 text-sm">
          <li>Heading hierarchy</li>
          <li>Paragraphs and muted text</li>
          <li>Lists, blockquotes and inline code</li>
        </ul>
        <ol class="list-decimal space-y-1 pl-5 text-sm">
          <li>Use tokens, not hard-coded colors</li>
          <li>Keep sizes in rem units</li>
          <li>Use semantic HTML</li>
        </ol>
        <p class="text-sm">
          Inline code: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">&lt;x-ui::button&gt;Save&lt;/x-ui::button&gt;</code>
          and a <a href="#" class="font-medium underline underline-offset-4">link with underline</a>.
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-2xl space-y-4">
  <blockquote class="border-l-2 border-border pl-4 text-sm italic text-muted-foreground">“Every joke is a tiny revolution.” — The Joke Tax Chronicles</blockquote>
  <ul class="list-disc space-y-1 pl-5 text-sm">
    <li>Heading hierarchy</li>
    <li>Paragraphs and muted text</li>
    <li>Lists, blockquotes and inline code</li>
  </ul>
  <ol class="list-decimal space-y-1 pl-5 text-sm">
    <li>Use tokens, not hard-coded colors</li>
    <li>Keep sizes in rem units</li>
    <li>Use semantic HTML</li>
  </ol>
  <p class="text-sm">
    Inline code: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs">&lt;x-ui::button&gt;Save&lt;/x-ui::button&gt;</code>
    and a <a href="#" class="font-medium underline underline-offset-4">link with underline</a>.
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Size scale reference"
    description="The text utilities below show the common sizes used in components and pages. Prefer text-sm for UI text and text-base for reading text; use larger sizes for headings and smaller ones for captions."
    note="Do not add fixed pixel font sizes. Use Tailwind text utilities and font-heading for headings.">
    <x-slot:preview>
      <div class="flex flex-wrap items-end gap-6">
        <span class="text-xs text-muted-foreground">text-xs</span>
        <span class="text-sm">text-sm</span>
        <span class="text-base">text-base</span>
        <span class="text-lg">text-lg</span>
        <span class="text-2xl font-semibold">text-2xl</span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap items-end gap-6">
  <span class="text-xs text-muted-foreground">text-xs</span>
  <span class="text-sm">text-sm</span>
  <span class="text-base">text-base</span>
  <span class="text-lg">text-lg</span>
  <span class="text-2xl font-semibold">text-2xl</span>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'Typography utilities',
    'description' => 'recommended text scale and style patterns; there is no Typography component.',
    'props' => [],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Weblegko UI does not ship a Typography component; the Typography page documents the recommended Tailwind scale. Use <code>font-heading</code> for headings, <code>text-muted-foreground</code> for secondary text, <code>leading-7</code> for body paragraphs, <code>text-balance</code> and <code>text-pretty</code> for wrapping, and <code>font-mono</code> for code. All sizes are rem-based Tailwind utilities, so they follow the root font size.</p>
      <p class="mt-2">Accessibility: keep a logical heading order (h1 then h2, h3), do not skip levels, and use semantic elements instead of styled divs for headings and paragraphs. Provide sufficient contrast; muted text should still meet AA on both themes. Links should be underlined or otherwise distinguishable beyond colour.</p>
      <p class="mt-2">Limitations: this is guidance, not a component. There is no <code>x-ui::typography</code>, no variant prop and no automatic dark-mode handling beyond theme tokens. If you need a reusable text component, wrap these classes in your own Blade partial.</p>',
  ])
</div>
