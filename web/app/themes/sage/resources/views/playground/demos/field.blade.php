@php
$c = app(\App\Content\ContentRepository::class)->demo('field')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-field"
  :title="$c['examples']['basic-field']['title']"
  :description="$c['examples']['basic-field']['description'] ?? null"
  :note="$c['examples']['basic-field']['note'] ?? null"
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
  id="validation-errors"
  :title="$c['examples']['validation-errors']['title']"
  :description="$c['examples']['validation-errors']['description'] ?? null"
  :note="$c['examples']['validation-errors']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::field-group class="max-w-sm">
        <x-ui::field invalid>
          <x-ui::field-label for="demo-field-user">Username</x-ui::field-label>
          <x-ui::input id="demo-field-user" aria-invalid="true" value="shadcn" />
          <x-ui::field-description>Taken usernames are not available.</x-ui::field-description>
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
  <x-ui::field-description>Taken usernames are not available.</x-ui::field-description>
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
  id="interactive-validation"
  :title="$c['examples']['interactive-validation']['title']"
  :description="$c['examples']['interactive-validation']['description'] ?? null"
  :note="$c['examples']['interactive-validation']['note'] ?? null"
>
    <x-slot:preview>
      <div x-data="{
        name: '',
        email: '',
        password: '',
        errors: { name: [], email: [], password: [] },
        submitted: false,
        validate() {
          const e = { name: [], email: [], password: [] };
          if (!this.name.trim()) e.name.push('Name is required.');
          if (!this.email.trim()) e.email.push('Email is required.');
          else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email)) e.email.push('Enter a valid email address.');
          if (!this.password) e.password.push('Password is required.');
          else if (this.password.length < 8) e.password.push('Password must be at least 8 characters.');
          this.errors = e;
          return !e.name.length && !e.email.length && !e.password.length;
        },
        submit() { if (this.validate()) this.submitted = true; },
        reset() { this.name = ''; this.email = ''; this.password = ''; this.errors = { name: [], email: [], password: [] }; this.submitted = false; }
      }" class="max-w-sm space-y-4">
        <form @submit.prevent="submit()" class="space-y-4" novalidate>
          <x-ui::field-group>
            <x-ui::field x-bind:data-invalid="errors.name.length ? 'true' : 'false'">
              <x-ui::field-label for="demo-form-name">Name</x-ui::field-label>
              <x-ui::input id="demo-form-name" x-model="name" @input="validate()" x-bind:aria-invalid="errors.name.length ? 'true' : 'false'" x-bind:aria-describedby="['demo-form-name-description', errors.name.length ? 'demo-form-name-error' : ''].filter(Boolean).join(' ')" />
              <x-ui::field-description id="demo-form-name-description">Shown on your profile.</x-ui::field-description>
              <x-ui::field-error id="demo-form-name-error" x-show="errors.name.length" x-cloak>
                <span x-text="errors.name[0]"></span>
              </x-ui::field-error>
            </x-ui::field>

            <x-ui::field x-bind:data-invalid="errors.email.length ? 'true' : 'false'">
              <x-ui::field-label for="demo-form-email">Email</x-ui::field-label>
              <x-ui::input id="demo-form-email" type="email" x-model="email" @input="validate()" x-bind:aria-invalid="errors.email.length ? 'true' : 'false'" x-bind:aria-describedby="['demo-form-email-description', errors.email.length ? 'demo-form-email-error' : ''].filter(Boolean).join(' ')" />
              <x-ui::field-description id="demo-form-email-description">We never share your email.</x-ui::field-description>
              <x-ui::field-error id="demo-form-email-error" x-show="errors.email.length" x-cloak>
                <span x-text="errors.email[0]"></span>
              </x-ui::field-error>
            </x-ui::field>

            <x-ui::field x-bind:data-invalid="errors.password.length ? 'true' : 'false'">
              <x-ui::field-label for="demo-form-password">Password</x-ui::field-label>
              <x-ui::input id="demo-form-password" type="password" x-model="password" @input="validate()" x-bind:aria-invalid="errors.password.length ? 'true' : 'false'" x-bind:aria-describedby="errors.password.length ? 'demo-form-password-error' : null" />
              <x-ui::field-error id="demo-form-password-error" x-show="errors.password.length" x-cloak>
                <span x-text="errors.password[0]"></span>
              </x-ui::field-error>
            </x-ui::field>
          </x-ui::field-group>

          <div class="flex items-center gap-3">
            <x-ui::button type="submit">Create account</x-ui::button>
            <x-ui::button type="button" variant="outline" @click="reset()">Reset</x-ui::button>
          </div>
        </form>

        <div x-show="submitted" x-cloak class="rounded-lg border border-border bg-muted/40 p-4 text-sm">
          Account created. Welcome!
          <x-ui::button type="button" variant="ghost" size="sm" class="ms-2" @click="reset()">Start over</x-ui::button>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{
  name: '',
  email: '',
  password: '',
  errors: { name: [], email: [], password: [] },
  submitted: false,
  validate() {
    const e = { name: [], email: [], password: [] };
    if (!this.name.trim()) e.name.push('Name is required.');
    if (!this.email.trim()) e.email.push('Email is required.');
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email)) e.email.push('Enter a valid email address.');
    if (!this.password) e.password.push('Password is required.');
    else if (this.password.length < 8) e.password.push('Password must be at least 8 characters.');
    this.errors = e;
    return !e.name.length && !e.email.length && !e.password.length;
  },
  submit() { if (this.validate()) this.submitted = true; },
  reset() { this.name = ''; this.email = ''; this.password = ''; this.errors = { name: [], email: [], password: [] }; this.submitted = false; }
}" class="max-w-sm space-y-4">
  <form @submit.prevent="submit()" class="space-y-4" novalidate>
    <x-ui::field-group>
      <x-ui::field x-bind:data-invalid="errors.name.length ? 'true' : 'false'">
        <x-ui::field-label for="demo-form-name">Name</x-ui::field-label>
        <x-ui::input id="demo-form-name" x-model="name" @input="validate()" x-bind:aria-invalid="errors.name.length ? 'true' : 'false'" x-bind:aria-describedby="['demo-form-name-description', errors.name.length ? 'demo-form-name-error' : ''].filter(Boolean).join(' ')" />
        <x-ui::field-description id="demo-form-name-description">Shown on your profile.</x-ui::field-description>
        <x-ui::field-error id="demo-form-name-error" x-show="errors.name.length" x-cloak>
          <span x-text="errors.name[0]"></span>
        </x-ui::field-error>
      </x-ui::field>

      <x-ui::field x-bind:data-invalid="errors.email.length ? 'true' : 'false'">
        <x-ui::field-label for="demo-form-email">Email</x-ui::field-label>
        <x-ui::input id="demo-form-email" type="email" x-model="email" @input="validate()" x-bind:aria-invalid="errors.email.length ? 'true' : 'false'" x-bind:aria-describedby="['demo-form-email-description', errors.email.length ? 'demo-form-email-error' : ''].filter(Boolean).join(' ')" />
        <x-ui::field-description id="demo-form-email-description">We never share your email.</x-ui::field-description>
        <x-ui::field-error id="demo-form-email-error" x-show="errors.email.length" x-cloak>
          <span x-text="errors.email[0]"></span>
        </x-ui::field-error>
      </x-ui::field>

      <x-ui::field x-bind:data-invalid="errors.password.length ? 'true' : 'false'">
        <x-ui::field-label for="demo-form-password">Password</x-ui::field-label>
        <x-ui::input id="demo-form-password" type="password" x-model="password" @input="validate()" x-bind:aria-invalid="errors.password.length ? 'true' : 'false'" x-bind:aria-describedby="errors.password.length ? 'demo-form-password-error' : null" />
        <x-ui::field-error id="demo-form-password-error" x-show="errors.password.length" x-cloak>
          <span x-text="errors.password[0]"></span>
        </x-ui::field-error>
      </x-ui::field>
    </x-ui::field-group>

    <div class="flex items-center gap-3">
      <x-ui::button type="submit">Create account</x-ui::button>
      <x-ui::button type="button" variant="outline" @click="reset()">Reset</x-ui::button>
    </div>
  </form>

  <div x-show="submitted" x-cloak class="rounded-lg border border-border bg-muted/40 p-4 text-sm">
    Account created. Welcome!
    <x-ui::button type="button" variant="ghost" size="sm" class="ms-2" @click="reset()">Start over</x-ui::button>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="field-group"
  :title="$c['examples']['field-group']['title']"
  :description="$c['examples']['field-group']['description'] ?? null"
  :note="$c['examples']['field-group']['note'] ?? null"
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
  id="horizontal-with-checkbox"
  :title="$c['examples']['horizontal-with-checkbox']['title']"
  :description="$c['examples']['horizontal-with-checkbox']['description'] ?? null"
  :note="$c['examples']['horizontal-with-checkbox']['note'] ?? null"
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
  id="responsive-orientation"
  :title="$c['examples']['responsive-orientation']['title']"
  :description="$c['examples']['responsive-orientation']['description'] ?? null"
  :note="$c['examples']['responsive-orientation']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::field-group class="max-w-2xl">
        <x-ui::field orientation="responsive">
          <x-ui::field-content>
            <x-ui::field-label for="demo-field-resp-name">Display name</x-ui::field-label>
            <x-ui::field-description>Shown on your public profile.</x-ui::field-description>
          </x-ui::field-content>
          <x-ui::input id="demo-field-resp-name" placeholder="Ada Lovelace" />
        </x-ui::field>
        <x-ui::field orientation="responsive">
          <x-ui::field-content>
            <x-ui::field-label for="demo-field-resp-lang">Language</x-ui::field-label>
          </x-ui::field-content>
          <x-ui::input id="demo-field-resp-lang" value="English" />
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-group class="max-w-2xl">
  <x-ui::field orientation="responsive">
    <x-ui::field-content>
      <x-ui::field-label for="demo-field-resp-name">Display name</x-ui::field-label>
      <x-ui::field-description>Shown on your public profile.</x-ui::field-description>
    </x-ui::field-content>
    <x-ui::input id="demo-field-resp-name" placeholder="Ada Lovelace" />
  </x-ui::field>
  <x-ui::field orientation="responsive">
    <x-ui::field-content>
      <x-ui::field-label for="demo-field-resp-lang">Language</x-ui::field-label>
    </x-ui::field-content>
    <x-ui::input id="demo-field-resp-lang" value="English" />
  </x-ui::field>
</x-ui::field-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="field-set-legend-and-separator"
  :title="$c['examples']['field-set-legend-and-separator']['title']"
  :description="$c['examples']['field-set-legend-and-separator']['description'] ?? null"
  :note="$c['examples']['field-set-legend-and-separator']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::field-set class="max-w-md">
        <x-ui::field-legend>Account</x-ui::field-legend>
        <x-ui::field-group class="mt-4">
          <x-ui::field orientation="horizontal">
            <x-ui::field-label for="demo-field-set-name" class="w-24">Name</x-ui::field-label>
            <x-ui::input id="demo-field-set-name" placeholder="Pedro Duarte" />
          </x-ui::field>
          <x-ui::field>
            <x-ui::field-label for="demo-field-set-bio">Bio</x-ui::field-label>
            <x-ui::textarea id="demo-field-set-bio" placeholder="Tell us about yourself."></x-ui::textarea>
            <x-ui::field-description>You can update this later.</x-ui::field-description>
          </x-ui::field>
        </x-ui::field-group>

        <x-ui::field-separator>Or continue with</x-ui::field-separator>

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
  <x-ui::field-legend>Account</x-ui::field-legend>
  <x-ui::field-group class="mt-4">
    <x-ui::field orientation="horizontal">
      <x-ui::field-label for="demo-field-set-name" class="w-24">Name</x-ui::field-label>
      <x-ui::input id="demo-field-set-name" placeholder="Pedro Duarte" />
    </x-ui::field>
    <x-ui::field>
      <x-ui::field-label for="demo-field-set-bio">Bio</x-ui::field-label>
      <x-ui::textarea id="demo-field-set-bio" placeholder="Tell us about yourself."></x-ui::textarea>
      <x-ui::field-description>You can update this later.</x-ui::field-description>
    </x-ui::field>
  </x-ui::field-group>

  <x-ui::field-separator>Or continue with</x-ui::field-separator>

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
  id="radio-group-in-field-set"
  :title="$c['examples']['radio-group-in-field-set']['title']"
  :description="$c['examples']['radio-group-in-field-set']['description'] ?? null"
  :note="$c['examples']['radio-group-in-field-set']['note'] ?? null"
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
  id="disabled-field"
  :title="$c['examples']['disabled-field']['title']"
  :description="$c['examples']['disabled-field']['description'] ?? null"
  :note="$c['examples']['disabled-field']['note'] ?? null"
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
  'demo' => 'field',
  'title' => 'x-ui::field',
  'props' => [
    ['class', 'string', '—'],
    ['orientation', 'string', 'vertical'],
    ['invalid', 'bool', 'false'],
    ['data-disabled', 'bool', '—'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
