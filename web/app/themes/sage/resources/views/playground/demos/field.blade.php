<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Field is a layout wrapper for one form control: label, control, description and error message. It supports vertical, horizontal and responsive orientation, an invalid state, and a full set of subcomponents for groups, fieldsets and radio groups.
  </p>

  <x-playground.example
    title="Basic field"
    description="Put a Field Label, a control and a Field Description inside Field. The label and description get even vertical gaps and stay readable on any width."
    >
    <x-slot:preview>
      <x-ui::field class="max-w-sm">
        <x-ui::field-label for="demo-field-email">Email</x-ui::field-label>
        <x-ui::input id="demo-field-email" type="email" placeholder="you@example.com" />
        <x-ui::field-description>We never share your email.</x-ui::field-description>
      </x-ui::field>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field class="max-w-sm">
  <x-ui::field-label for="demo-field-email">Email</x-ui::field-label>
  <x-ui::input id="demo-field-email" type="email" placeholder="you@example.com" />
  <x-ui::field-description>We never share your email.</x-ui::field-description>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Validation errors"
    description="Set invalid on Field, aria-invalid=&quot;true&quot; on the control, and pass messages to Field Error. One message renders as text; several messages render as a list."
    note="<code>Field Error</code> can also take a string array from validation, for example <code>:errors=&quot;$errors-&gt;get('username')&quot;</code>. The container has <code>role=&quot;alert&quot;</code>, so screen readers announce new errors.">
    <x-slot:preview>
      <x-ui::field-group class="max-w-sm">
        <x-ui::field invalid>
          <x-ui::field-label for="demo-field-user">Username</x-ui::field-label>
          <x-ui::input id="demo-field-user" aria-invalid="true" value="shadcn" />
          <x-ui::field-error :errors="['Username is already taken.']" />
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-field-password">Password</x-ui::field-label>
          <x-ui::input id="demo-field-password" type="password" aria-invalid="true" />
          <x-ui::field-error :errors="['Password is required.', 'Password must be at least 8 characters.']" />
        </x-ui::field>

        <x-ui::field>
          <x-ui::field-label for="demo-field-error-slot">Email</x-ui::field-label>
          <x-ui::input id="demo-field-error-slot" aria-invalid="true" />
          <x-ui::field-error>Custom error message in the slot.</x-ui::field-error>
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field invalid>
  <x-ui::field-label for="demo-field-user">Username</x-ui::field-label>
  <x-ui::input id="demo-field-user" aria-invalid="true" value="shadcn" />
  <x-ui::field-error :errors="['Username is already taken.']" />
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-field-password">Password</x-ui::field-label>
  <x-ui::input id="demo-field-password" type="password" aria-invalid="true" />
  <x-ui::field-error :errors="['Password is required.', 'Password must be at least 8 characters.']" />
</x-ui::field>

<x-ui::field>
  <x-ui::field-label for="demo-field-error-slot">Email</x-ui::field-label>
  <x-ui::input id="demo-field-error-slot" aria-invalid="true" />
  <x-ui::field-error>Custom error message in the slot.</x-ui::field-error>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Field Group"
    description="Field Group stacks several fields with a larger gap. It is also a container query context, which the responsive orientation uses."
    >
    <x-slot:preview>
      <x-ui::field-group class="max-w-sm">
        <x-ui::field>
          <x-ui::field-label for="demo-field-group-name">Full name</x-ui::field-label>
          <x-ui::input id="demo-field-group-name" placeholder="Ada Lovelace" />
        </x-ui::field>
        <x-ui::field>
          <x-ui::field-label for="demo-field-group-bio">Bio</x-ui::field-label>
          <x-ui::textarea id="demo-field-group-bio" placeholder="Tell us about yourself."></x-ui::textarea>
          <x-ui::field-description>Short bio, up to 160 characters.</x-ui::field-description>
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-group class="max-w-sm">
  <x-ui::field>
    <x-ui::field-label for="demo-field-group-name">Full name</x-ui::field-label>
    <x-ui::input id="demo-field-group-name" placeholder="Ada Lovelace" />
  </x-ui::field>
  <x-ui::field>
    <x-ui::field-label for="demo-field-group-bio">Bio</x-ui::field-label>
    <x-ui::textarea id="demo-field-group-bio" placeholder="Tell us about yourself."></x-ui::textarea>
    <x-ui::field-description>Short bio, up to 160 characters.</x-ui::field-description>
  </x-ui::field>
</x-ui::field-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Horizontal with checkbox"
    description="Use orientation=&quot;horizontal&quot; to place a checkbox or switch next to text. Field Content holds Field Title and Field Description; the control aligns to the top line."
    >
    <x-slot:preview>
      <x-ui::field-group class="max-w-md">
        <x-ui::field orientation="horizontal">
          <x-ui::checkbox id="demo-field-news" checked />
          <x-ui::field-content>
            <x-ui::field-title>Enable notifications</x-ui::field-title>
            <x-ui::field-description>Send me product updates and release notes.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>

        <x-ui::field orientation="horizontal">
          <x-ui::switch id="demo-field-security" checked />
          <x-ui::field-content>
            <x-ui::field-title>Two-factor authentication</x-ui::field-title>
            <x-ui::field-description>Ask for a code from your authenticator app.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field orientation="horizontal">
  <x-ui::checkbox id="demo-field-news" checked />
  <x-ui::field-content>
    <x-ui::field-title>Enable notifications</x-ui::field-title>
    <x-ui::field-description>Send me product updates and release notes.</x-ui::field-description>
  </x-ui::field-content>
</x-ui::field>

<x-ui::field orientation="horizontal">
  <x-ui::switch id="demo-field-security" checked />
  <x-ui::field-content>
    <x-ui::field-title>Two-factor authentication</x-ui::field-title>
    <x-ui::field-description>Ask for a code from your authenticator app.</x-ui::field-description>
  </x-ui::field-content>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Responsive orientation"
    description="orientation=&quot;responsive&quot; places the label and the control in one row when the Field Group is wide enough, and stacks them on narrow screens. Resize the window to see it change."
    note="The breakpoint is a container query (<code>@md/field-group</code>), not a viewport query. The Field Group must be the parent (or an ancestor) to provide the container.">
    <x-slot:preview>
      <x-ui::field-group class="max-w-2xl">
        <x-ui::field orientation="responsive">
          <x-ui::field-label for="demo-field-resp-name" class="w-40">Display name</x-ui::field-label>
          <x-ui::input id="demo-field-resp-name" placeholder="Ada Lovelace" />
          <x-ui::field-description>Shown on your public profile.</x-ui::field-description>
        </x-ui::field>
        <x-ui::field orientation="responsive">
          <x-ui::field-label for="demo-field-resp-lang" class="w-40">Language</x-ui::field-label>
          <x-ui::input id="demo-field-resp-lang" value="English" />
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-group class="max-w-2xl">
  <x-ui::field orientation="responsive">
    <x-ui::field-label for="demo-field-resp-name" class="w-40">Display name</x-ui::field-label>
    <x-ui::input id="demo-field-resp-name" placeholder="Ada Lovelace" />
    <x-ui::field-description>Shown on your public profile.</x-ui::field-description>
  </x-ui::field>
  <x-ui::field orientation="responsive">
    <x-ui::field-label for="demo-field-resp-lang" class="w-40">Language</x-ui::field-label>
    <x-ui::input id="demo-field-resp-lang" value="English" />
  </x-ui::field>
</x-ui::field-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Field Set, Legend and Separator"
    description="Field Set groups related fields into a fieldset. Field Legend renders the section title; variant=&quot;label&quot; makes it smaller like a label. Field Separator splits groups with an optional text marker."
    >
    <x-slot:preview>
      <x-ui::field-set class="max-w-md">
        <x-ui::field-legend>Profile</x-ui::field-legend>
        <x-ui::field-group>
          <x-ui::field orientation="horizontal">
            <x-ui::field-label for="demo-field-set-name" class="w-24">Name</x-ui::field-label>
            <x-ui::input id="demo-field-set-name" placeholder="Pedro Duarte" />
          </x-ui::field>
          <x-ui::field-separator>Or</x-ui::field-separator>
          <x-ui::field>
            <x-ui::field-label for="demo-field-set-bio">Bio</x-ui::field-label>
            <x-ui::textarea id="demo-field-set-bio" placeholder="Tell us about yourself."></x-ui::textarea>
            <x-ui::field-description>You can update this later.</x-ui::field-description>
          </x-ui::field>
        </x-ui::field-group>

        <x-ui::field-separator />

        <x-ui::field-group>
          <x-ui::field-legend variant="label">Security</x-ui::field-legend>
          <x-ui::field>
            <x-ui::field-label for="demo-field-set-pass">New password</x-ui::field-label>
            <x-ui::input id="demo-field-set-pass" type="password" />
          </x-ui::field>
        </x-ui::field-group>
      </x-ui::field-set>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-set class="max-w-md">
  <x-ui::field-legend>Profile</x-ui::field-legend>
  <x-ui::field-group>
    <x-ui::field orientation="horizontal">
      <x-ui::field-label for="demo-field-set-name" class="w-24">Name</x-ui::field-label>
      <x-ui::input id="demo-field-set-name" placeholder="Pedro Duarte" />
    </x-ui::field>
    <x-ui::field-separator>Or</x-ui::field-separator>
    <x-ui::field>
      <x-ui::field-label for="demo-field-set-bio">Bio</x-ui::field-label>
      <x-ui::textarea id="demo-field-set-bio" placeholder="Tell us about yourself."></x-ui::textarea>
      <x-ui::field-description>You can update this later.</x-ui::field-description>
    </x-ui::field>
  </x-ui::field-group>

  <x-ui::field-separator />

  <x-ui::field-group>
    <x-ui::field-legend variant="label">Security</x-ui::field-legend>
    <x-ui::field>
      <x-ui::field-label for="demo-field-set-pass">New password</x-ui::field-label>
      <x-ui::input id="demo-field-set-pass" type="password" />
    </x-ui::field>
  </x-ui::field-group>
</x-ui::field-set>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Radio group in Field Set"
    description="Compose Radio Group with Field Set and Field Legend. Each option uses a horizontal Field with a description, so the helper text and the label move together."
    >
    <x-slot:preview>
      <x-ui::field-set class="max-w-md">
        <x-ui::field-legend variant="label">Plan</x-ui::field-legend>
        <x-ui::field-group>
          <x-ui::radio-group name="demo-field-plan" value="starter">
            <x-ui::field orientation="horizontal">
              <x-ui::radio-group-item id="demo-field-plan-starter" value="starter" />
              <x-ui::field-content>
                <x-ui::field-label for="demo-field-plan-starter">Starter</x-ui::field-label>
                <x-ui::field-description>For personal projects and prototypes.</x-ui::field-description>
              </x-ui::field-content>
            </x-ui::field>
            <x-ui::field orientation="horizontal">
              <x-ui::radio-group-item id="demo-field-plan-pro" value="pro" />
              <x-ui::field-content>
                <x-ui::field-label for="demo-field-plan-pro">Pro</x-ui::field-label>
                <x-ui::field-description>Unlimited components and priority support.</x-ui::field-description>
              </x-ui::field-content>
            </x-ui::field>
          </x-ui::radio-group>
        </x-ui::field-group>
      </x-ui::field-set>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-set class="max-w-md">
  <x-ui::field-legend variant="label">Plan</x-ui::field-legend>
  <x-ui::field-group>
    <x-ui::radio-group name="demo-field-plan" value="starter">
      <x-ui::field orientation="horizontal">
        <x-ui::radio-group-item id="demo-field-plan-starter" value="starter" />
        <x-ui::field-content>
          <x-ui::field-label for="demo-field-plan-starter">Starter</x-ui::field-label>
          <x-ui::field-description>For personal projects and prototypes.</x-ui::field-description>
        </x-ui::field-content>
      </x-ui::field>
      <x-ui::field orientation="horizontal">
        <x-ui::radio-group-item id="demo-field-plan-pro" value="pro" />
        <x-ui::field-content>
          <x-ui::field-label for="demo-field-plan-pro">Pro</x-ui::field-label>
          <x-ui::field-description>Unlimited components and priority support.</x-ui::field-description>
        </x-ui::field-content>
      </x-ui::field>
    </x-ui::radio-group>
  </x-ui::field-group>
</x-ui::field-set>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled field"
    description="Add data-disabled=&quot;true&quot; to Field to dim the label. Disable the control itself with the native disabled attribute."
    >
    <x-slot:preview>
      <x-ui::field data-disabled="true" class="max-w-sm">
        <x-ui::field-label for="demo-field-disabled">Workspace URL</x-ui::field-label>
        <x-ui::input id="demo-field-disabled" value="acme.weblegko.dev" disabled />
        <x-ui::field-description>Contact support to change the URL.</x-ui::field-description>
      </x-ui::field>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field data-disabled="true" class="max-w-sm">
  <x-ui::field-label for="demo-field-disabled">Workspace URL</x-ui::field-label>
  <x-ui::input id="demo-field-disabled" value="acme.weblegko.dev" disabled />
  <x-ui::field-description>Contact support to change the URL.</x-ui::field-description>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::field',
    'description' => 'renders a role="group" layout wrapper for one form control.',
    'props' => [
      ['orientation', 'string', 'vertical', 'Layout: vertical, horizontal or responsive (one row on wide Field Group containers).'],
      ['invalid', 'bool', 'false', 'Marks the field as invalid: sets data-invalid and the destructive text color.'],
      ['data-disabled', 'bool', '—', 'Pass data-disabled="true" to dim labels and labels of nested fields.'],
    ],
    'slots' => [
      ['default', 'Field Label, a control and Field Description / Field Error.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::field-label</code> — native label with field spacing; props: <code>for</code>.</li>
        <li><code>x-ui::field-description</code> — muted helper text.</li>
        <li><code>x-ui::field-error</code> — error message with <code>role=&quot;alert&quot;</code>; prop: <code>errors</code> (array of strings or objects with a <code>message</code> key); or use the default slot.</li>
        <li><code>x-ui::field-content</code> — flex column for Field Title + Field Description in horizontal fields.</li>
        <li><code>x-ui::field-title</code> — label-like title for checkbox, switch and radio options.</li>
        <li><code>x-ui::field-group</code> — vertical stack with a larger gap; container query context for responsive fields.</li>
        <li><code>x-ui::field-set</code> — native fieldset; <code>x-ui::field-legend</code> — legend with prop <code>variant</code> (<code>legend</code> or <code>label</code>).</li>
        <li><code>x-ui::field-separator</code> — separator with optional text in the default slot.</li>
      </ul>
      <p class="mt-2">All subcomponents forward attributes and have no JavaScript and no events.</p>',
  ])
</div>
