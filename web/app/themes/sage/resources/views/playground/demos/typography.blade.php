@php
$c = app(\App\Content\ContentRepository::class)->demo('typography')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="heading-and-paragraph-scale"
  :title="$c['examples']['heading-and-paragraph-scale']['title']"
  :description="$c['examples']['heading-and-paragraph-scale']['description'] ?? null"
  :note="$c['examples']['heading-and-paragraph-scale']['note'] ?? null"
>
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
  id="quotes-lists-and-inline-code"
  :title="$c['examples']['quotes-lists-and-inline-code']['title']"
  :description="$c['examples']['quotes-lists-and-inline-code']['description'] ?? null"
  :note="$c['examples']['quotes-lists-and-inline-code']['note'] ?? null"
>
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
  id="size-scale-reference"
  :title="$c['examples']['size-scale-reference']['title']"
  :description="$c['examples']['size-scale-reference']['description'] ?? null"
  :note="$c['examples']['size-scale-reference']['note'] ?? null"
>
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
  'demo' => 'typography',
  'title' => 'Typography utilities',
  'props' => [
  ['class', 'string', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>
