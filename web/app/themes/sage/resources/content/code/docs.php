<?php

return [
    'configuration.1' => 'wp acorn vendor:publish --tag=weblegko-ui-config
wp acorn config:clear',
    'configuration.2' => 'wp acorn config:clear
wp acorn optimize:clear
wp acorn config:cache',
    'configuration.3' => '\'button\' => [
    \'variants\' => [
        \'brand\' => \'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400\',
    ],
    \'sizes\' => [
        \'xl\' => \'h-12 px-6 text-base\',
    ],
],',
    'configuration.4' => '<x-ui::button variant="brand" size="xl">Start now</x-ui::button>',
    'configuration.5' => '@source "../../config/**/*.php";',
    'configuration.6' => '\'icon\' => [
    \'prefix\' => \'lucide\',
],',
    'configuration.7' => '\'class_groups\' => [
    \'my-size\' => [[\'my-size\' => [\'sm\', \'lg\']]],
],',
    'first-component.1' => '<x-ui::button>Save changes</x-ui::button>
<x-ui::button variant="outline" size="sm">Cancel</x-ui::button>
<x-ui::button variant="ghost">Reset</x-ui::button>',
    'first-component.2' => '<x-ui::button type="submit" id="save-profile" aria-label="Save profile">
  Save profile
</x-ui::button>

<x-ui::button href="/settings/" variant="outline">
  Open settings
</x-ui::button>

<x-ui::button disabled aria-busy="true">
  <x-ui::spinner class="size-4" />
  Saving...
</x-ui::button>',
    'first-component.3' => '<x-ui::button variant="secondary">
  <x-ui::icon name="check" data-icon="inline-start" />
  Confirm
</x-ui::button>',
    'first-component.4' => '<div class="rounded-xl border border-border p-4">
  <h3 class="text-sm font-medium">{{ $title }}</h3>
  <div class="mt-2">{{ $slot }}</div>
</div>',
    'first-component.5' => '<x-panel>
  <x-slot:title>Profile</x-slot:title>
  <x-ui::button>Save</x-ui::button>
</x-panel>',
    'first-component.6' => '<x-ui::dialog>
  <x-ui::dialog-trigger>Open dialog</x-ui::dialog-trigger>
  <x-ui::dialog-content>
    <x-ui::dialog-header>
      <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
      <x-ui::dialog-description>Make changes and save when you are done.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Cancel</x-ui::dialog-close>
      <x-ui::button>Save changes</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>',
    'first-component.7' => '@php
    $isSaving = false;
    $buttonLabel = \'Save changes\';
    $buttonVariant = \'default\';
@endphp

<x-ui::button
    :variant="$buttonVariant"
    :disabled="$isSaving"
    aria-label="Save profile"
>
    {{ $buttonLabel }}
</x-ui::button>',
    'first-component.8' => '<x-ui::button
    x-data="{ saving: false }"
    x-on:click="saving = true"
    x-bind:disabled="saving"
>
    <x-ui::spinner class="size-4" x-show="saving" />
    <span x-text="saving ? \'Saving...\' : \'Save changes\'">Save changes</span>
</x-ui::button>',
    'first-component.9' => '<x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">
    Custom class
</x-ui::button>',
    'icons.1' => '<x-ui::icon name="activity" />
<x-ui::icon name="arrow-right" class="size-4" />
<x-ui::icon name="plus" size="5" />',
    'icons.2' => '<x-ui::button size="icon" aria-label="Add item">
    <x-ui::icon name="plus" />
</x-ui::button>

<x-ui::icon name="circle-info" class="size-5" aria-label="Information" />

<x-ui::icon name="circle-info" class="size-5" title="Information" />',
    'icons.3' => 'wp acorn icons:cache
wp acorn icons:clear',
    'installation.1' => '{
  "autoload": {
    "classmap": ["app/UI/Components/"]
  },
  "require": {
    "weblegko/ui": "@dev"
  },
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/ecomsys/weblegko-ui"
    }
  ],
  "minimum-stability": "dev",
  "prefer-stable": true
}',
    'installation.2' => 'cd web/app/themes/your-theme
composer update weblegko/ui

# Registry по умолчанию: github:ecomsys/weblegko-registry@main
# Локальный Registry: WEBLEGKO_UI_REGISTRY_URL=/path/to/weblegko-registry
wp acorn weblegko:add button
wp acorn weblegko:add dialog',
    'installation.3' => 'composer show weblegko/ui
ls app/UI/Components
ls app/UI/Components/.weblegko-ui
wp acorn weblegko:list
wp acorn weblegko:status --check',
    'installation.4' => 'wp acorn package:discover
wp acorn view:clear',
    'introduction.1' => '<x-ui::button>Save changes</x-ui::button>

<x-ui::button variant="outline" size="sm">Cancel</x-ui::button>',
    'production.1' => 'cd web/app/themes/your-theme
npm ci
npm run build',
    'production.2' => '@vite([\'resources/css/app.css\', \'resources/js/app.js\'])',
    'production.3' => 'cd web/app/themes/your-theme
composer install --no-dev --optimize-autoloader',
    'production.4' => 'wp acorn optimize
wp acorn icons:cache',
    'production.5' => 'wp acorn optimize:clear
wp acorn view:clear
wp acorn config:clear
wp acorn icons:clear',
    'production.6' => 'cd web/app/themes/your-theme
composer update weblegko/ui
wp acorn weblegko:status --check
npm run build
wp acorn optimize:clear
wp acorn package:discover
wp acorn view:clear',
    'setup.1' => '"extra": {
  "acorn": {
    "providers": [
      "Weblegko\\\\UI\\\\WeblegkoServiceProvider"
    ]
  }
}',
    'setup.2' => 'wp acorn package:discover',
    'setup.3' => '@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";
@import "./weblegko-ui.generated.css";

@source "../../app/**/*.php";
@source "../**/*.blade.php";
@source "../**/*.js";
@source "../../app/UI/Components/**/*.blade.php";
@source "../../app/UI/Components/**/*.php";
@source "../../app/UI/Components/**/*.js";',
    'setup.4' => 'import Alpine from \'alpinejs\';
import { install } from \'./weblegko-ui.generated.js\';

window.Alpine = Alpine;
install(Alpine);
Alpine.start();',
    'setup.5' => 'npm install alpinejs',
    'setup.6' => '@vite([\'resources/css/app.css\', \'resources/js/app.js\'])',
    'setup.7' => 'npm install
npm run dev
npm run build',
    'styling.1' => '@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";
@import "./weblegko-ui.generated.css";

@source "../../app/UI/Components/**/*.blade.php";
@source "../../app/UI/Components/**/*.php";
@source "../../app/UI/Components/**/*.js";',
    'styling.2' => ':root {
  --primary: oklch(0.54 0.21 262);
  --primary-foreground: oklch(0.985 0 0);
  --ring: oklch(0.65 0.15 262);
  --radius: 0.75rem;
}

.dark {
  --primary: oklch(0.72 0.17 262);
  --primary-foreground: oklch(0.145 0 0);
}',
    'styling.3' => '// In a Blade template: $attributes->twMerge([...]) is used by component views.
// In a component class:
return $this->cx(\'base-class\', $this->resolveVariant(...));

// In plain PHP:
use Weblegko\\UI\\Support\\ClassNames;

$class = ClassNames::merge(\'bg-muted px-2\', \'bg-primary px-4\');',
    'styling.4' => '\'class_groups\' => [
    \'my-size\' => [[\'my-size\' => [\'sm\', \'lg\']]],
],',
    'styling.5' => 'var CONFIG = {
  ENABLE_VIEWPORT_SCALE: true,
  BREAKPOINT: 1440,
  DESIGN_WIDTH: 1440,
  BASE_FONT: 16
};
// On resize and on load:
if (window.innerWidth >= BREAKPOINT) {
  document.documentElement.style.fontSize =
    (BASE_FONT * (window.innerWidth / BREAKPOINT)) + \'px\';
} else {
  document.documentElement.style.fontSize = BASE_FONT + \'px\';
}',
    'theming.1' => '<html lang="en" class="dark">
  <body class="bg-background text-foreground">
    <!-- Components use the dark palette. -->
  </body>
</html>',
    'theming.2' => '<script>
  if (localStorage.getItem(\'playground-theme\') === \'dark\') {
    document.documentElement.classList.add(\'dark\');
  }
</script>',
    'theming.3' => 'const root = document.documentElement;
const toggle = document.getElementById(\'playground-theme-toggle\');
toggle?.addEventListener(\'click\', () => {
  const dark = root.classList.toggle(\'dark\');
  localStorage.setItem(\'playground-theme\', dark ? \'dark\' : \'light\');
});',
    'theming.4' => ':root {
  --background: oklch(0.99 0.005 250);
  --foreground: oklch(0.18 0.02 250);
  --primary: oklch(0.54 0.21 262);
  --primary-foreground: oklch(0.985 0 0);
  --ring: oklch(0.65 0.15 262);
  --radius: 0.75rem;
}

.dark {
  --background: oklch(0.16 0.02 250);
  --foreground: oklch(0.97 0.01 250);
  --primary: oklch(0.72 0.17 262);
  --primary-foreground: oklch(0.145 0 0);
}',
    'theming.5' => '\'button\' => [
    \'variants\' => [
        \'brand\' => \'bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400\',
    ],
],',
    'troubleshooting.1' => 'composer show weblegko/ui
ls vendor/weblegko/ui
ls app/UI/Components
wp acorn weblegko:status --check
wp acorn about
wp acorn package:discover
wp acorn view:clear',
    'troubleshooting.2' => 'cd weblegko-playground
rm -f web/app/cache/acorn/framework/cache/packages.php
rm -f web/app/cache/acorn/framework/cache/services.php
rm -f web/app/cache/acorn/framework/views/*.php',
    'setup.8' => 'import { fileURLToPath, URL } from \'node:url\';

export default defineConfig({
  resolve: {
    alias: {
      \'@weblegko-ui\': fileURLToPath(new URL(\'./vendor/weblegko/ui/resources/js\', import.meta.url)),
    },
  },
});',
];
