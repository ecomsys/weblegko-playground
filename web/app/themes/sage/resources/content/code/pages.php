<?php

return [
    'home.1' => 'weblegko-ui/
├── composer.json            # package weblegko/ui, PSR-4, Acorn discovery
├── config/weblegko-ui.php   # variants, icon prefix, tailwind-merge class groups
├── src/
│   ├── WeblegkoServiceProvider.php
│   ├── Components/          # PHP component classes
│   └── Support/ClassNames.php
└── resources/
    ├── views/components/    # Blade templates (namespace ui)
    ├── css/weblegko-ui.css  # tokens, variants and base styles
    └── js/                  # Alpine modules, ui.js and floating.js',
    'home.2' => '"repositories": [
  {
    "type": "path",
    "url": "/absolute/path/to/weblegko-ui",
    "options": { "symlink": true }
  }
],
"require": {
  "weblegko/ui": "@dev"
}',
    'home.3' => 'composer update weblegko/ui',
    'home.4' => '@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";

@source "../../vendor/weblegko/ui/resources/views/**/*.blade.php";
@source "../../vendor/weblegko/ui/src/**/*.php";
@source "../../vendor/weblegko/ui/resources/js/**/*.js";',
    'home.5' => 'import Alpine from \'alpinejs\';
import { install } from \'../../vendor/weblegko/ui/resources/js/ui.js\';

window.Alpine = Alpine;
install(Alpine);
Alpine.start();',
    'home.6' => '<x-ui::button>Save changes</x-ui::button>
<x-ui::button variant="outline" size="sm">Cancel</x-ui::button>',
];
