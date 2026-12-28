<?php

return [
    'prose' => [
        'p1' => 'Icon renders any Lucide SVG on the server through <code>x-ui::icon</code>. Pass the Lucide name in kebab-case; the component prefixes it with <code>lucide-</code> automatically. The full catalog is provided by <code>mallardduck/blade-lucide-icons</code>; only the requested SVG is read from disk and emitted as inline SVG.',
    ],
    'examples' => [
        'search-the-lucide-catalog' => [
            'title' => 'Search the Lucide catalog',
            'description' => 'Type part of an icon name and submit the form. The page renders up to 96 matching icons; the full catalog is not pushed to the browser as one block of SVGs. Click an icon name to open it in the preview panel.',
            'note' => 'Catalog size is derived from the SVG files installed by Composer, not from a hand-written list.',
        ],
        'preview-and-copy' => [
            'title' => 'Preview and copy',
            'description' => 'The selected icon is rendered once at a larger size. Use the buttons to copy its name or the Blade call. The preview updates through the preview query parameter.',
            'note' => 'Copying uses the browser clipboard API; if it is unavailable, select the text manually.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Size comes from Tailwind size utilities. The SVG viewBox stays 24 by 24, so the icon remains sharp at every size.',
            'note' => 'Prefer size-* over width and height classes for consistent square icons.',
        ],
        'stroke-width-and-colour' => [
            'title' => 'Stroke width and colour',
            'description' => 'stroke-width is passed as an SVG attribute. Colour comes from currentColor, so text-* utilities change the icon colour.',
            'note' => 'stroke-width accepts the usual Lucide values such as 1, 1.5, 2 and 2.5.',
        ],
        'accessibility' => [
            'title' => 'Accessibility',
            'description' => 'Decorative icons receive aria-hidden=&quot;true&quot; by default. Add aria-label for meaningful icons, and title for an accessible name element.',
            'note' => 'When aria-label is present, aria-hidden becomes false.',
        ],
        'unknown-icon' => [
            'title' => 'Unknown icon',
            'description' => 'An unknown name does not throw a fatal error. In debug mode a small HTML comment is emitted; in production nothing is rendered.',
            'note' => 'Do not substitute an unknown icon with a random one.',
        ],
    ],
    'api' => [
        'x-ui::icon' => [
            'description' => 'server-rendered inline SVG from the Lucide catalog.',
            'props' => [
                'name' => 'Lucide icon name in kebab-case, with or without the lucide- prefix.',
                'class' => 'Merged with the root classes.',
                'size' => 'Appends size-{value} to the class list.',
                'stroke-width' => 'Passed to the SVG stroke-width attribute.',
                'aria-label' => 'Makes the icon available to assistive technology.',
                'aria-hidden' => 'Defaults to true unless aria-label or title is present.',
                'title' => 'Creates a title element and accessible name.',
                'any attributes' => 'Passed to the SVG element, including data-*.',
            ],
            'notes' => '<p>Icon renders an inline <code>&lt;svg&gt;</code> with <code>xmlns</code>, <code>viewBox=&quot;0 0 24 24&quot;</code>, <code>fill=&quot;none&quot;</code>, <code>stroke=&quot;currentColor&quot;</code>, <code>stroke-width=&quot;2&quot;</code>, <code>stroke-linecap=&quot;round&quot;</code> and <code>stroke-linejoin=&quot;round&quot;</code>. The root SVG does not add <code>data-slot</code>; components that need a slot, such as Spinner, set it themselves.</p>
      <p class="mt-2">Catalog: the icon names come from the SVG files installed by <code>mallardduck/blade-lucide-icons</code>. Run <code>wp acorn icons:cache</code> in production to build the manifest and avoid directory scanning. The catalog is not shipped in the JavaScript bundle.</p>
      <p class="mt-2">Errors: unknown names do not throw. In debug mode a short HTML comment is emitted; in production the output is empty. No random fallback icon is used.</p>',
        ],
    ],
];
