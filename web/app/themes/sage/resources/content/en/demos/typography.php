<?php

return [
    'prose' => [
        'p1' => 'Typography is a style guide, not a component. Weblegko UI has no Typography component; use Tailwind utilities and theme tokens to build headings, paragraphs, lists, quotes and code. The examples below show the recommended scale and the tokens that adapt to light and dark themes.',
    ],
    'examples' => [
        'heading-and-paragraph-scale' => [
            'title' => 'Heading and paragraph scale',
            'description' => 'Use font-heading for headings, tracking-tight for large titles and text-muted-foreground for secondary text. Keep sizes in rem-based Tailwind utilities so they follow the root font size.',
            'note' => 'This page is documentation only. There is no x-ui::typography component; the classes are standard Tailwind utilities.',
        ],
        'quotes-lists-and-inline-code' => [
            'title' => 'Quotes, lists and inline code',
            'description' => 'Use border and padding for blockquotes, list-disc or list-decimal for lists and rounded muted backgrounds for inline code. Links should use font-medium with underline and underline-offset.',
            'note' => 'Semantic HTML matters more than the class names: use h1-h6, p, ul, ol, blockquote and code in the right order.',
        ],
        'size-scale-reference' => [
            'title' => 'Size scale reference',
            'description' => 'The text utilities below show the common sizes used in components and pages. Prefer text-sm for UI text and text-base for reading text; use larger sizes for headings and smaller ones for captions.',
            'note' => 'Do not add fixed pixel font sizes. Use Tailwind text utilities and font-heading for headings.',
        ],
    ],
    'api' => [
        'Typography utilities' => [
            'description' => 'recommended text scale and style patterns; there is no Typography component.',
            'notes' => '<p>Weblegko UI does not ship a Typography component; the Typography page documents the recommended Tailwind scale. Use <code>font-heading</code> for headings, <code>text-muted-foreground</code> for secondary text, <code>leading-7</code> for body paragraphs, <code>text-balance</code> and <code>text-pretty</code> for wrapping, and <code>font-mono</code> for code. All sizes are rem-based Tailwind utilities, so they follow the root font size.</p>
      <p class="mt-2">Accessibility: keep a logical heading order (h1 then h2, h3), do not skip levels, and use semantic elements instead of styled divs for headings and paragraphs. Provide sufficient contrast; muted text should still meet AA on both themes. Links should be underlined or otherwise distinguishable beyond colour.</p>
      <p class="mt-2">Limitations: this is guidance, not a component. There is no <code>x-ui::typography</code>, no variant prop and no automatic dark-mode handling beyond theme tokens. If you need a reusable text component, wrap these classes in your own Blade partial.</p>',
        ],
    ],
];
