<?php

return [
    'home.1' => 'weblegko-ui/ (Core)
├── composer.json            # package weblegko/ui, PSR-4, Acorn discovery
├── config/weblegko-ui.php   # variants, icon prefix, registry, local paths
├── src/
│   ├── WeblegkoServiceProvider.php
│   ├── Components/Component.php
│   ├── Registry/            # GitHub/local registry, bundles, catalog
│   ├── Install/             # add/update/sync, lock, generated files
│   └── Console/Commands/    # wp acorn weblegko:*
└── resources/
    ├── css/weblegko-ui.css  # core tokens and base styles
    └── js/runtime.js        # Alpine installer runtime

app/UI/Components/ (Copy into Project)
└── Button/                  # installed by wp acorn weblegko:add button
    ├── Button.php
    ├── button.blade.php
    └── component.json',
    'home.2' => '"autoload": {
  "classmap": ["app/UI/Components/"]
},
"repositories": [
  {
    "type": "vcs",
    "url": "https://github.com/ecomsys/weblegko-ui"
  }
],
"minimum-stability": "dev",
"prefer-stable": true,
"require": {
  "weblegko/ui": "@dev"
}',
    'home.3' => 'composer update weblegko/ui
wp acorn weblegko:add button',
    'home.4' => '@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";
@import "./weblegko-ui.generated.css";

@source "../../app/UI/Components/**/*.blade.php";
@source "../../app/UI/Components/**/*.php";
@source "../../app/UI/Components/**/*.js";',
    'home.5' => 'import Alpine from \'alpinejs\';
import { install } from \'./weblegko-ui.generated.js\';

window.Alpine = Alpine;
install(Alpine);
Alpine.start();',
    'home.6' => '<x-ui::button>Save changes</x-ui::button>
<x-ui::button variant="outline" size="sm">Cancel</x-ui::button>',
];
