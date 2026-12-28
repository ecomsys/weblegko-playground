<?php

return [
    'prose' => [
        'p1' => 'Avatar shows a user or entity image with a fallback when the image is missing or fails to load. Use it in lists, messages, cards and navigation. Size prop switches between default, sm and lg; Avatar Image fades in after load and hides itself on error so Avatar Fallback takes over.',
    ],
    'examples' => [
        'sizes-and-fallback' => [
            'title' => 'Sizes and fallback',
            'description' => 'Provide Avatar Fallback with initials. Sizes are default, sm and lg. The fallback is shown immediately and remains visible if there is no image or the image fails to load.',
            'note' => 'The root is a span with role-less presentation; set alt on Avatar Image for accessibility. Fallback text should be concise, usually initials.',
        ],
        'image-with-fallback' => [
            'title' => 'Image with fallback',
            'description' => 'Put Avatar Image before Avatar Fallback. The image loads asynchronously; on error the Alpine failed state hides it and shows the fallback. The image uses object-cover and a rounded full shape.',
            'note' => 'Broken image sources are handled by x-on:error. There is no loading spinner or delay; use a placeholder fallback or Skeleton if loading time matters.',
        ],
        'in-a-list-or-message' => [
            'title' => 'In a list or message',
            'description' => 'Avatar composes well with text and icons in flex rows. Because it has shrink-0 and fixed size, it stays aligned while the text wraps.',
            'note' => 'Avatar is inline layout and is not portaled. Its colour border comes from after:* pseudo-element classes on the root, so add border utilities on the root if you need a custom outline.',
        ],
    ],
    'api' => [
        'x-ui::avatar' => [
            'description' => 'image with automatic fallback for user or entity avatars.',
            'props' => [
                'size' => 'default, sm or lg. default is size-8, sm size-6, lg size-10.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root span.',
            ],
            'slots' => [
                'default' => 'Avatar Image and Avatar Fallback.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::avatar-image</code> — <code>img</code> with <code>aspect-square size-full object-cover</code>, <code>x-show=&quot;!failed&quot;</code> and <code>x-on:error=&quot;failed = true&quot;</code>. Pass <code>src</code>, <code>alt</code> and other img attributes. It is hidden after an error, so the fallback remains.</li>
        <li><code>x-ui::avatar-fallback</code> — absolutely positioned centred text with <code>bg-muted</code>; smaller font in <code>size=&quot;sm&quot;</code>. It stays in the DOM and shows while the image loads or on failure.</li>
      </ul>
      <p class="mt-2">A11y: Avatar itself has no role or label. Provide meaningful <code>alt</code> on Avatar Image; fallback initials are decorative and should not duplicate the alt text. The Alpine state is just <code>{ failed: false }</code> with no events or methods, and the component has no focus or keyboard behavior. Image loading is handled by the browser.</p>
      <p class="mt-2">Limitations: only three sizes; no status indicator, group stacking or automatic initials generation. The root is <code>select-none overflow-hidden rounded-full</code> with a pseudo-element border, so custom border colours need utilities on the root or overrides. There is no delayed fallback and no retry when an image later loads. Avatar is inline and is not portaled.</p>',
        ],
    ],
];
