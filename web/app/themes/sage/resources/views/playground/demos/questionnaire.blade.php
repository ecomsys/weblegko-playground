<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Questionnaire is a multi-step form for asking one question at a time. It shows one item per step, validates required items, supports skipping, progress text, choice shortcuts and collects answers into one object on submit.
  </p>

  <x-playground.example
    title="Multi-step questionnaire"
    description="Each Questionnaire Item is one step. Progress shows the current position. Previous is disabled on the first step; Next is replaced by Submit on the last step; Skip appears only on skippable items. On submit the component hides the questions and dispatches ui-questionnaire-submit with the answers object."
    note="Required items with no checked choice and no typed text show the Questionnaire Error message and focus the first choice. Enter inside a text input moves to the next step or submits. Shortcuts 1/2/3 select a choice when focus is not in a text field.">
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
    title="Required validation"
    description="Required items block Next until they have a checked choice or non-empty text input. The error message comes from the error component message attribute and is hidden again on the next change. The last item is a required email input; Submit validates it before finishing."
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
    title="Choice shortcuts"
    description="Set shortcut on a choice to show a key hint. Pressing that key selects the choice while focus is not inside a text field. Disabled choices ignore their shortcut."
    note="Shortcuts use a single character such as <code>1</code> or <code>a</code>. Focus on the first choice with Tab, then press a key, or use the shortcut while focus is anywhere in the questionnaire.">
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
    title="Custom buttons and labels"
    description="Questionnaire Next, Previous, Skip and Submit extend Button, so they accept variant, size and custom slot text. Use them for a different tone or a compact layout."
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
    'title' => 'x-ui::questionnaire',
    'description' => 'renders a multi-step form that displays one questionnaire item at a time.',
    'props' => [
      ['class', 'string', '—', 'Applied to the form element.'],
    ],
    'events' => [
      ['ui-questionnaire-submit', '{ answers: object }', 'Dispatched on finish with collected answers keyed by item name.'],
    ],
    'slots' => [
      ['default', 'Questionnaire Progress, Questionnaire Item elements and Questionnaire Actions.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::questionnaire-progress</code> — step counter; text is updated automatically (&quot;Question 1 of 3&quot;, then &quot;Completed&quot;).</li>
        <li><code>x-ui::questionnaire-item</code> — one step; props <code>name</code> (required), <code>required</code> (default false), <code>skippable</code> (default false).</li>
        <li><code>x-ui::questionnaire-title</code>, <code>x-ui::questionnaire-description</code> — heading and helper text.</li>
        <li><code>x-ui::questionnaire-choices</code>, <code>x-ui::questionnaire-choice</code> — choice list; choice props <code>value</code> (required), <code>type</code> (<code>radio</code> default, <code>checkbox</code>), <code>name</code> (optional; defaults to the item name), <code>checked</code>, <code>disabled</code>, <code>shortcut</code>. Use <code>x-ui::questionnaire-choice-description</code> inside a choice for secondary text.</li>
        <li><code>x-ui::questionnaire-input</code> — single-line input; prop <code>type</code> (default <code>text</code>); other attributes pass to the input. Textareas are not supported.</li>
        <li><code>x-ui::questionnaire-error</code> — error message; set <code>message</code> for the text. It is hidden until validation fails and has <code>role=&quot;alert&quot;</code>.</li>
        <li><code>x-ui::questionnaire-actions</code>, <code>x-ui::questionnaire-previous</code>, <code>questionnaire-next</code>, <code>questionnaire-skip</code>, <code>questionnaire-submit</code> — action row. The buttons extend Button and accept <code>variant</code> and <code>size</code>. Previous is disabled on step 1; Next is hidden on the last step; Submit is shown on the last step; Skip is shown only for skippable items.</li>
      </ul>
      <p class="mt-2">Enter in a single-line input triggers the next action. Choice shortcuts work when focus is not in a text field. <code>finish()</code> validates the current required item, collects answers, hides the questions and actions, sets the progress to &quot;Completed&quot; and dispatches the submit event. Call <code>Alpine.$data(root).reset()</code> to restore the first step and clear all answers, or listen for the default form submit which is prevented and calls <code>finish()</code>.</p>',
  ])
</div>
