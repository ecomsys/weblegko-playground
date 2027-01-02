<?php

return [
    'prose' => [
        'p1' => 'Cookie Consent asks visitors for permission before storing non-essential cookies. It supports required and optional categories, a preferences dialog, persisted consent and events for the host application. The component never loads third-party scripts by itself.',
    ],
    'examples' => [
        'sandbox' => [
            'title' => 'Interactive sandbox',
            'description' => 'Use the control buttons to reset, show, accept, reject and reopen preferences. The panel shows the current and stored consent state.',
            'note' => 'Reset clears the stored consent from localStorage and makes the banner appear again. The component exposes reset(), show(), openPreferences(), accept() and reject() for integration.',
        ],
        'first-visit' => [
            'title' => 'First visit',
            'description' => 'On first visit the banner is shown and optional categories are disabled until consent.',
            'note' => 'Required categories stay enabled and cannot be turned off.',
        ],
        'custom-texts' => [
            'title' => 'Custom texts',
            'description' => 'Override titles, descriptions and button labels.',
            'note' => 'All visible strings can be localized through props.',
        ],
    ],
    'api' => [
        'x-ui::cookie-consent' => [
            'description' => 'cookie consent banner with categories and preferences dialog.',
            'props' => [
                'title' => 'Banner title. Default: We use cookies.',
                'description' => 'Banner description. Default: We use cookies to improve your experience and analyze traffic.',
                'acceptLabel' => 'Accept button label. Default: Accept all.',
                'rejectLabel' => 'Reject button label. Default: Reject all.',
                'preferencesLabel' => 'Preferences button label. Default: Preferences.',
                'storageKey' => 'localStorage key for consent. Default: weblegko-cookie-consent.',
                'expires' => 'Consent lifetime in days. Default: 365.',
                'showPreferences' => 'Show preferences button and dialog. Default: true.',
                'position' => 'Banner position: bottom, top or center. Default: bottom.',
                'categories' => 'Array of categories with key, label, description, required and default. Default: [].',
                'saveLabel' => 'Save button label. Default: Save preferences.',
                'acceptAllLabel' => 'Accept all button label in dialog. Default: Accept all.',
                'rejectAllLabel' => 'Reject all button label in dialog. Default: Reject all.',
                'preferencesTitle' => 'Dialog title. Default: Cookie preferences.',
                'preferencesDescription' => 'Dialog description. Default: Choose which cookies you allow.',
                'class' => 'Additional classes for the banner container.',
            ],
            'events' => [
                'ui-cookie-consent' => 'Dispatched after consent is saved. Payload: { consent }.',
                'ui-cookie-consent-reset' => 'Dispatched after reset().',
            ],
            'slots' => [
                ['—'],
            ],
            'notes' => '<p>The root element has <code>data-slot="cookie-consent"</code> and uses <code>x-data="uiCookieConsent(...)"</code>. Consent is stored in localStorage under storageKey and expires after the configured number of days. Required categories are always enabled.</p>
      <p class="mt-2">The preferences dialog has <code>role="dialog"</code> and <code>aria-modal="true"</code>. Clicking the backdrop or pressing Escape closes it. Focus moves to the first control when opened.</p>
      <p class="mt-2">Public methods: <code>accept()</code>, <code>reject()</code>, <code>show()</code>, <code>openPreferences()</code>, <code>close()</code>, <code>acceptAll()</code>, <code>rejectAll()</code>, <code>save()</code> and <code>reset()</code>. Use them through Alpine: <code>Alpine.$data(root)</code>.</p>',
        ],
    ],
];
