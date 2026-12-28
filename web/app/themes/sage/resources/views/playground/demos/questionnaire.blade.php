@php
$c = app(\App\Content\ContentRepository::class)->demo('questionnaire')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="multi-step-questionnaire"
  :title="$c['examples']['multi-step-questionnaire']['title']"
  :description="$c['examples']['multi-step-questionnaire']['description'] ?? null"
  :note="$c['examples']['multi-step-questionnaire']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-lg" x-data="{ answers: null }" x-on:ui-questionnaire-submit="answers = $event.detail.answers">
        <div x-ref="quiz">
          <x-ui::questionnaire>
            <x-ui::questionnaire-progress />
            <x-ui::questionnaire-item name="role" :required="true">
              <x-ui::questionnaire-title>What best describes your role?</x-ui::questionnaire-title>
              <x-ui::questionnaire-description>Choose the option that fits your daily work, or type your own answer.</x-ui::questionnaire-description>
              <x-ui::questionnaire-choices>
                <x-ui::questionnaire-choice value="developer" name="role" shortcut="1">
                  Developer
                  <x-ui::questionnaire-choice-description>Builds interfaces and applications.</x-ui::questionnaire-choice-description>
                </x-ui::questionnaire-choice>
                <x-ui::questionnaire-choice value="designer" name="role" shortcut="2">
                  Designer
                  <x-ui::questionnaire-choice-description>Designs layouts, flows and visuals.</x-ui::questionnaire-choice-description>
                </x-ui::questionnaire-choice>
                <x-ui::questionnaire-choice value="other" name="role" shortcut="3">
                  Other
                  <x-ui::questionnaire-choice-description>Type your own answer below.</x-ui::questionnaire-choice-description>
                </x-ui::questionnaire-choice>
                <x-ui::questionnaire-choice value="unavailable" name="role" disabled>Unavailable option</x-ui::questionnaire-choice>
              </x-ui::questionnaire-choices>
              <x-ui::questionnaire-input name="role_other" placeholder="Another answer..." />
              <x-ui::questionnaire-error message="Choose an option or type your answer." />
            </x-ui::questionnaire-item>

            <x-ui::questionnaire-item name="details" :required="true">
              <x-ui::questionnaire-title>Which details matter most?</x-ui::questionnaire-title>
              <x-ui::questionnaire-description>Select all that apply.</x-ui::questionnaire-description>
              <x-ui::questionnaire-choices>
                <x-ui::questionnaire-choice type="checkbox" value="accessibility" name="details">
                  Accessibility
                  <x-ui::questionnaire-choice-description>Keyboard support, focus states and ARIA attributes.</x-ui::questionnaire-choice-description>
                </x-ui::questionnaire-choice>
                <x-ui::questionnaire-choice type="checkbox" value="responsive" name="details">
                  Responsive layout
                  <x-ui::questionnaire-choice-description>Works on mobile and desktop.</x-ui::questionnaire-choice-description>
                </x-ui::questionnaire-choice>
                <x-ui::questionnaire-choice type="checkbox" value="themes" name="details">Light and dark themes</x-ui::questionnaire-choice>
              </x-ui::questionnaire-choices>
              <x-ui::questionnaire-error message="Select at least one detail." />
            </x-ui::questionnaire-item>

            <x-ui::questionnaire-item name="feedback" :skippable="true">
              <x-ui::questionnaire-title>Anything else?</x-ui::questionnaire-title>
              <x-ui::questionnaire-description>This question is optional; use Skip to pass it.</x-ui::questionnaire-description>
              <x-ui::questionnaire-input name="feedback" placeholder="Optional notes" />
            </x-ui::questionnaire-item>

            <x-ui::questionnaire-actions>
              <x-ui::questionnaire-previous />
              <x-ui::questionnaire-skip />
              <x-ui::questionnaire-next />
              <x-ui::questionnaire-submit />
            </x-ui::questionnaire-actions>
          </x-ui::questionnaire>
        </div>
        <template x-if="answers">
          <div class="mt-5 grid gap-3 rounded-lg border border-border p-4">
            <p class="text-sm font-medium">Submitted answers</p>
            <pre class="overflow-x-auto rounded-md bg-muted p-3 text-xs" x-text="JSON.stringify(answers, null, 2)"></pre>
            <x-ui::button variant="outline" size="sm" class="w-fit" x-on:click="Alpine.$data($refs.quiz.querySelector('[data-slot=questionnaire]')).reset(); answers = null">Start over</x-ui::button>
          </div>
        </template>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-lg" x-data="{ answers: null }" x-on:ui-questionnaire-submit="answers = $event.detail.answers">
  <div x-ref="quiz">
    <x-ui::questionnaire>
      <x-ui::questionnaire-progress />
      <x-ui::questionnaire-item name="role" :required="true">
        <x-ui::questionnaire-title>What best describes your role?</x-ui::questionnaire-title>
        <x-ui::questionnaire-description>Choose the option that fits your daily work, or type your own answer.</x-ui::questionnaire-description>
        <x-ui::questionnaire-choices>
          <x-ui::questionnaire-choice value="developer" name="role" shortcut="1">
            Developer
            <x-ui::questionnaire-choice-description>Builds interfaces and applications.</x-ui::questionnaire-choice-description>
          </x-ui::questionnaire-choice>
          <x-ui::questionnaire-choice value="designer" name="role" shortcut="2">
            Designer
            <x-ui::questionnaire-choice-description>Designs layouts, flows and visuals.</x-ui::questionnaire-choice-description>
          </x-ui::questionnaire-choice>
          <x-ui::questionnaire-choice value="other" name="role" shortcut="3">
            Other
            <x-ui::questionnaire-choice-description>Type your own answer below.</x-ui::questionnaire-choice-description>
          </x-ui::questionnaire-choice>
          <x-ui::questionnaire-choice value="unavailable" name="role" disabled>Unavailable option</x-ui::questionnaire-choice>
        </x-ui::questionnaire-choices>
        <x-ui::questionnaire-input name="role_other" placeholder="Another answer..." />
        <x-ui::questionnaire-error message="Choose an option or type your answer." />
      </x-ui::questionnaire-item>

      <x-ui::questionnaire-item name="details" :required="true">
        <x-ui::questionnaire-title>Which details matter most?</x-ui::questionnaire-title>
        <x-ui::questionnaire-description>Select all that apply.</x-ui::questionnaire-description>
        <x-ui::questionnaire-choices>
          <x-ui::questionnaire-choice type="checkbox" value="accessibility" name="details">
            Accessibility
            <x-ui::questionnaire-choice-description>Keyboard support, focus states and ARIA attributes.</x-ui::questionnaire-choice-description>
          </x-ui::questionnaire-choice>
          <x-ui::questionnaire-choice type="checkbox" value="responsive" name="details">
            Responsive layout
            <x-ui::questionnaire-choice-description>Works on mobile and desktop.</x-ui::questionnaire-choice-description>
          </x-ui::questionnaire-choice>
          <x-ui::questionnaire-choice type="checkbox" value="themes" name="details">Light and dark themes</x-ui::questionnaire-choice>
        </x-ui::questionnaire-choices>
        <x-ui::questionnaire-error message="Select at least one detail." />
      </x-ui::questionnaire-item>

      <x-ui::questionnaire-item name="feedback" :skippable="true">
        <x-ui::questionnaire-title>Anything else?</x-ui::questionnaire-title>
        <x-ui::questionnaire-description>This question is optional; use Skip to pass it.</x-ui::questionnaire-description>
        <x-ui::questionnaire-input name="feedback" placeholder="Optional notes" />
      </x-ui::questionnaire-item>

      <x-ui::questionnaire-actions>
        <x-ui::questionnaire-previous />
        <x-ui::questionnaire-skip />
        <x-ui::questionnaire-next />
        <x-ui::questionnaire-submit />
      </x-ui::questionnaire-actions>
    </x-ui::questionnaire>
  </div>
  <template x-if="answers">
    <div class="mt-5 grid gap-3 rounded-lg border border-border p-4">
      <p class="text-sm font-medium">Submitted answers</p>
      <pre class="overflow-x-auto rounded-md bg-muted p-3 text-xs" x-text="JSON.stringify(answers, null, 2)"></pre>
      <x-ui::button variant="outline" size="sm" class="w-fit" x-on:click="Alpine.$data($refs.quiz.querySelector('[data-slot=questionnaire]')).reset(); answers = null">Start over</x-ui::button>
    </div>
  </template>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="required-validation"
  :title="$c['examples']['required-validation']['title']"
  :description="$c['examples']['required-validation']['description'] ?? null"
  :note="$c['examples']['required-validation']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-lg" x-data="{ done: false }" x-on:ui-questionnaire-submit="done = true">
        <x-ui::questionnaire>
          <x-ui::questionnaire-progress />
          <x-ui::questionnaire-item name="plan" :required="true">
            <x-ui::questionnaire-title>Which plan do you want?</x-ui::questionnaire-title>
            <x-ui::questionnaire-choices>
              <x-ui::questionnaire-choice value="starter" name="plan">Starter</x-ui::questionnaire-choice>
              <x-ui::questionnaire-choice value="pro" name="plan">Pro</x-ui::questionnaire-choice>
            </x-ui::questionnaire-choices>
            <x-ui::questionnaire-error message="Select a plan to continue." />
          </x-ui::questionnaire-item>
          <x-ui::questionnaire-item name="email" :required="true">
            <x-ui::questionnaire-title>Where should we send the invoice?</x-ui::questionnaire-title>
            <x-ui::questionnaire-input name="email" type="email" placeholder="you@example.com" />
            <x-ui::questionnaire-error message="Enter your email address." />
          </x-ui::questionnaire-item>
          <x-ui::questionnaire-actions>
            <x-ui::questionnaire-previous />
            <x-ui::questionnaire-next />
            <x-ui::questionnaire-submit />
          </x-ui::questionnaire-actions>
        </x-ui::questionnaire>
        <p class="mt-4 text-sm text-muted-foreground" x-show="done" x-cloak>Answers collected. Submit event fired.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-lg" x-data="{ done: false }" x-on:ui-questionnaire-submit="done = true">
  <x-ui::questionnaire>
    <x-ui::questionnaire-progress />
    <x-ui::questionnaire-item name="plan" :required="true">
      <x-ui::questionnaire-title>Which plan do you want?</x-ui::questionnaire-title>
      <x-ui::questionnaire-choices>
        <x-ui::questionnaire-choice value="starter" name="plan">Starter</x-ui::questionnaire-choice>
        <x-ui::questionnaire-choice value="pro" name="plan">Pro</x-ui::questionnaire-choice>
      </x-ui::questionnaire-choices>
      <x-ui::questionnaire-error message="Select a plan to continue." />
    </x-ui::questionnaire-item>
    <x-ui::questionnaire-item name="email" :required="true">
      <x-ui::questionnaire-title>Where should we send the invoice?</x-ui::questionnaire-title>
      <x-ui::questionnaire-input name="email" type="email" placeholder="you@example.com" />
      <x-ui::questionnaire-error message="Enter your email address." />
    </x-ui::questionnaire-item>
    <x-ui::questionnaire-actions>
      <x-ui::questionnaire-previous />
      <x-ui::questionnaire-next />
      <x-ui::questionnaire-submit />
    </x-ui::questionnaire-actions>
  </x-ui::questionnaire>
  <p class="mt-4 text-sm text-muted-foreground" x-show="done" x-cloak>Answers collected. Submit event fired.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="choice-shortcuts"
  :title="$c['examples']['choice-shortcuts']['title']"
  :description="$c['examples']['choice-shortcuts']['description'] ?? null"
  :note="$c['examples']['choice-shortcuts']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-lg">
        <x-ui::questionnaire>
          <x-ui::questionnaire-item name="direction" :skippable="true">
            <x-ui::questionnaire-title>How should the interface react?</x-ui::questionnaire-title>
            <x-ui::questionnaire-description>Press 1, 2 or 3 to pick an option. Use Skip to pass.</x-ui::questionnaire-description>
            <x-ui::questionnaire-choices>
              <x-ui::questionnaire-choice value="delegation" name="direction" shortcut="1">Delegation</x-ui::questionnaire-choice>
              <x-ui::questionnaire-choice value="questions" name="direction" shortcut="2">Question prompts</x-ui::questionnaire-choice>
              <x-ui::questionnaire-choice value="both" name="direction" shortcut="3">Both together</x-ui::questionnaire-choice>
            </x-ui::questionnaire-choices>
            <x-ui::questionnaire-error message="Pick an option." />
          </x-ui::questionnaire-item>
          <x-ui::questionnaire-actions>
            <x-ui::questionnaire-previous />
            <x-ui::questionnaire-skip />
            <x-ui::questionnaire-next />
            <x-ui::questionnaire-submit />
          </x-ui::questionnaire-actions>
        </x-ui::questionnaire>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::questionnaire>
  <x-ui::questionnaire-item name="direction" :skippable="true">
    <x-ui::questionnaire-title>How should the interface react?</x-ui::questionnaire-title>
    <x-ui::questionnaire-description>Press 1, 2 or 3 to pick an option. Use Skip to pass.</x-ui::questionnaire-description>
    <x-ui::questionnaire-choices>
      <x-ui::questionnaire-choice value="delegation" name="direction" shortcut="1">Delegation</x-ui::questionnaire-choice>
      <x-ui::questionnaire-choice value="questions" name="direction" shortcut="2">Question prompts</x-ui::questionnaire-choice>
      <x-ui::questionnaire-choice value="both" name="direction" shortcut="3">Both together</x-ui::questionnaire-choice>
    </x-ui::questionnaire-choices>
    <x-ui::questionnaire-error message="Pick an option." />
  </x-ui::questionnaire-item>
  <x-ui::questionnaire-actions>
    <x-ui::questionnaire-previous />
    <x-ui::questionnaire-skip />
    <x-ui::questionnaire-next />
    <x-ui::questionnaire-submit />
  </x-ui::questionnaire-actions>
</x-ui::questionnaire>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-buttons-and-labels"
  :title="$c['examples']['custom-buttons-and-labels']['title']"
  :description="$c['examples']['custom-buttons-and-labels']['description'] ?? null"
  :note="$c['examples']['custom-buttons-and-labels']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-lg" x-data="{ sent: false }" x-on:ui-questionnaire-submit="sent = true">
        <x-ui::questionnaire>
          <x-ui::questionnaire-item name="topic">
            <x-ui::questionnaire-title>Welcome! Ready to start?</x-ui::questionnaire-title>
            <x-ui::questionnaire-description>This short tour has two optional questions.</x-ui::questionnaire-description>
          </x-ui::questionnaire-item>
          <x-ui::questionnaire-item name="topic" :skippable="true">
            <x-ui::questionnaire-title>What should we improve first?</x-ui::questionnaire-title>
            <x-ui::questionnaire-input name="topic" placeholder="For example: onboarding" />
          </x-ui::questionnaire-item>
          <x-ui::questionnaire-actions>
            <x-ui::questionnaire-previous size="sm">Back</x-ui::questionnaire-previous>
            <x-ui::questionnaire-skip variant="ghost" size="sm">Not now</x-ui::questionnaire-skip>
            <x-ui::questionnaire-next variant="secondary" size="sm">Continue</x-ui::questionnaire-next>
            <x-ui::questionnaire-submit size="sm">Send answers</x-ui::questionnaire-submit>
          </x-ui::questionnaire-actions>
        </x-ui::questionnaire>
        <p class="mt-4 text-sm text-muted-foreground" x-show="sent" x-cloak>Thanks! Your answers were sent.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-lg" x-data="{ sent: false }" x-on:ui-questionnaire-submit="sent = true">
  <x-ui::questionnaire>
    <x-ui::questionnaire-item name="topic">
      <x-ui::questionnaire-title>Welcome! Ready to start?</x-ui::questionnaire-title>
      <x-ui::questionnaire-description>This short tour has two optional questions.</x-ui::questionnaire-description>
    </x-ui::questionnaire-item>
    <x-ui::questionnaire-item name="topic" :skippable="true">
      <x-ui::questionnaire-title>What should we improve first?</x-ui::questionnaire-title>
      <x-ui::questionnaire-input name="topic" placeholder="For example: onboarding" />
    </x-ui::questionnaire-item>
    <x-ui::questionnaire-actions>
      <x-ui::questionnaire-previous size="sm">Back</x-ui::questionnaire-previous>
      <x-ui::questionnaire-skip variant="ghost" size="sm">Not now</x-ui::questionnaire-skip>
      <x-ui::questionnaire-next variant="secondary" size="sm">Continue</x-ui::questionnaire-next>
      <x-ui::questionnaire-submit size="sm">Send answers</x-ui::questionnaire-submit>
    </x-ui::questionnaire-actions>
  </x-ui::questionnaire>
  <p class="mt-4 text-sm text-muted-foreground" x-show="sent" x-cloak>Thanks! Your answers were sent.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'questionnaire',
  'title' => 'x-ui::questionnaire',
  'props' => [
    ['class', 'string', '—'],
  ],
  'events' => [
    ['ui-questionnaire-submit', '{ answers: object }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
