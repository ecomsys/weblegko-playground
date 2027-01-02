@php
$c = app(\App\Content\ContentRepository::class)->demo('cookie-consent');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="sandbox" :title="$c['examples']['sandbox']['title']" :description="$c['examples']['sandbox']['description'] ?? null" :note="$c['examples']['sandbox']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-3xl space-y-4" x-data="{
        ready: false,
        consent: null,
        lastConsent: null,
        stateText: 'none',
        init() {
          this.$nextTick(() => {
            const host = this.$refs.host.querySelector('[data-slot=\'cookie-consent\']');
            this.consent = window.Alpine.$data(host);
            this.ready = true;
            this.refresh();
          });
        },
        refresh() {
          if (!this.consent) return;
          this.stateText = JSON.stringify(this.consent.state);
          try {
            const stored = localStorage.getItem(this.consent.storageKey);
            this.lastConsent = stored ? JSON.parse(stored) : null;
          } catch (e) { this.lastConsent = null; }
        },
        reset() { this.consent.reset(); this.refresh(); },
        show() { this.consent.show(); this.refresh(); },
        open() { this.consent.openPreferences(); this.refresh(); },
        accept() { this.consent.accept(); this.refresh(); },
        reject() { this.consent.reject(); this.refresh(); }
      }" x-on:ui-cookie-consent.window="refresh()" x-on:ui-cookie-consent-reset.window="refresh()">
        <div class="flex flex-wrap gap-2">
          <x-ui::button type="button" size="sm" x-on:click="reset()">Reset state</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="show()">Show banner</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="open()">Open preferences</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="accept()">Accept all</x-ui::button>
          <x-ui::button type="button" variant="outline" size="sm" x-on:click="reject()">Reject optional</x-ui::button>
        </div>
        <div class="grid gap-2 rounded-lg border border-border bg-muted/30 p-3 text-xs">
          <p><span class="font-medium">Visible:</span> <span x-text="consent ? consent.visible : '—'"></span></p>
          <p><span class="font-medium">Preferences open:</span> <span x-text="consent ? consent.open : '—'"></span></p>
          <p><span class="font-medium">Current state:</span> <span x-text="stateText"></span></p>
          <p><span class="font-medium">Stored consent:</span> <span x-text="lastConsent ? JSON.stringify(lastConsent) : 'none'"></span></p>
        </div>
        <div x-ref="host">
          <x-ui::cookie-consent
            title="We use cookies"
            description="We use cookies to improve your experience and analyze traffic."
            position="bottom"
            :expires="30"
            :categories="[
              ['key' => 'necessary', 'label' => 'Necessary', 'description' => 'Required for the site to work.', 'required' => true],
              ['key' => 'analytics', 'label' => 'Analytics', 'description' => 'Helps us understand usage.', 'required' => false, 'default' => false],
              ['key' => 'marketing', 'label' => 'Marketing', 'description' => 'Used for personalized ads.', 'required' => false, 'default' => false],
            ]" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ ... }">
  <button type="button" @click="reset()">Reset state</button>
  <button type="button" @click="show()">Show banner</button>
  <button type="button" @click="open()">Open preferences</button>
  <button type="button" @click="accept()">Accept all</button>
  <button type="button" @click="reject()">Reject optional</button>

  <x-ui::cookie-consent
    :expires="30"
    :categories="[
      ['key' => 'necessary', 'label' => 'Necessary', 'required' => true],
      ['key' => 'analytics', 'label' => 'Analytics', 'required' => false],
      ['key' => 'marketing', 'label' => 'Marketing', 'required' => false],
    ]" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="first-visit" :title="$c['examples']['first-visit']['title']" :description="$c['examples']['first-visit']['description'] ?? null" :note="$c['examples']['first-visit']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::cookie-consent position="bottom" :categories="[
          ['key' => 'necessary', 'label' => 'Necessary', 'required' => true],
          ['key' => 'analytics', 'label' => 'Analytics', 'required' => false],
        ]" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::cookie-consent position="bottom" :categories="[
  ['key' => 'necessary', 'label' => 'Necessary', 'required' => true],
  ['key' => 'analytics', 'label' => 'Analytics', 'required' => false],
]" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="custom-texts" :title="$c['examples']['custom-texts']['title']" :description="$c['examples']['custom-texts']['description'] ?? null" :note="$c['examples']['custom-texts']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::cookie-consent
          title="We value your privacy"
          description="Choose which cookies you allow."
          acceptLabel="Accept"
          rejectLabel="Decline"
          preferencesLabel="Manage"
          preferencesTitle="Privacy settings"
          preferencesDescription="Update your preferences at any time."
          saveLabel="Save"
          acceptAllLabel="Accept all"
          rejectAllLabel="Reject all"
          position="bottom" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::cookie-consent
  title="We value your privacy"
  description="Choose which cookies you allow."
  acceptLabel="Accept"
  rejectLabel="Decline"
  preferencesLabel="Manage"
  saveLabel="Save" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'cookie-consent',
  'title' => 'x-ui::cookie-consent',
  'props' => [
    ['title', 'string', 'We use cookies'],
    ['description', 'string', 'We use cookies to improve your experience and analyze traffic.'],
    ['acceptLabel', 'string', 'Accept all'],
    ['rejectLabel', 'string', 'Reject all'],
    ['preferencesLabel', 'string', 'Preferences'],
    ['storageKey', 'string', 'weblegko-cookie-consent'],
    ['expires', 'int', '365'],
    ['showPreferences', 'bool', 'true'],
    ['position', 'string', 'bottom'],
    ['categories', 'array', '[]'],
    ['saveLabel', 'string', 'Save preferences'],
    ['acceptAllLabel', 'string', 'Accept all'],
    ['rejectAllLabel', 'string', 'Reject all'],
    ['preferencesTitle', 'string', 'Cookie preferences'],
    ['preferencesDescription', 'string', 'Choose which cookies you allow.'],
    ['class', 'string', '—'],
  ],
  'events' => [
    ['ui-cookie-consent', '{ consent }'],
    ['ui-cookie-consent-reset', '{}'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>