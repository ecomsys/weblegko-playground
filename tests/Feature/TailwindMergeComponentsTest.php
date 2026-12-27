<?php

require_once dirname(__DIR__, 2) . '/web/app/themes/sage/vendor/autoload.php';
require_once __DIR__ . '/../Support/BladeTestApp.php';

use Tests\Support\BladeTestApp;

if (! function_exists('componentClassTokens')) {
    /**
     * @return array<int, string>
     */
    function componentClassTokens(string $html, string $slot): array
    {
        if (! preg_match('/<[^>]*data-slot="' . preg_quote($slot, '/') . '"[^>]*>/', $html, $tag)) {
            test()->fail("Tag data-slot=\"{$slot}\" not found in rendered HTML.");
        }

        if (! preg_match('/\bclass="([^"]*)"/', $tag[0], $class)) {
            return [];
        }

        $value = html_entity_decode($class[1], ENT_QUOTES | ENT_HTML5);

        return array_values(array_filter(preg_split('/\s+/', trim($value)) ?: []));
    }
}

dataset('component overrides', [
    'button' => [
        '<x-ui::button class="h-12 px-8">Save</x-ui::button>',
        'button',
        ['class' => 'h-12 px-8', 'absent' => ['h-8', 'px-2.5'], 'keep' => ['inline-flex', 'focus-visible:ring-3']],
    ],
    'input' => [
        '<x-ui::input class="h-12 px-8 text-lg" />',
        'input',
        ['class' => 'h-12 px-8 text-lg', 'absent' => ['h-8', 'px-2.5', 'text-base'], 'keep' => ['w-full', 'rounded-lg']],
    ],
    'textarea' => [
        '<x-ui::textarea class="min-h-24 px-8 py-8 text-lg">Hello</x-ui::textarea>',
        'textarea',
        ['class' => 'min-h-24 px-8 py-8 text-lg', 'absent' => ['min-h-16', 'px-2.5', 'py-2', 'text-base'], 'keep' => ['w-full', 'border-input']],
    ],
    'badge' => [
        '<x-ui::badge class="h-8 w-40 px-4 py-2 text-sm">New</x-ui::badge>',
        'badge',
        ['class' => 'h-8 w-40 px-4 py-2 text-sm', 'absent' => ['h-5', 'w-fit', 'px-2', 'py-0.5', 'text-xs'], 'keep' => ['inline-flex', 'border']],
    ],
    'avatar' => [
        '<x-ui::avatar class="size-10 rounded-lg">AB</x-ui::avatar>',
        'avatar',
        ['class' => 'size-10 rounded-lg', 'absent' => ['size-8', 'rounded-full'], 'keep' => ['group/avatar', 'overflow-hidden']],
    ],
    'card' => [
        '<x-ui::card class="overflow-visible rounded-2xl py-8 text-lg">Card</x-ui::card>',
        'card',
        ['class' => 'overflow-visible rounded-2xl py-8 text-lg', 'absent' => ['overflow-hidden', 'rounded-xl', 'py-(--card-spacing)', 'text-sm'], 'keep' => ['group/card', 'bg-card']],
    ],
    'dialog content' => [
        '<x-ui::dialog><x-ui::dialog-content class="max-w-lg p-8">Dialog</x-ui::dialog-content></x-ui::dialog>',
        'dialog-content',
        ['class' => 'max-w-lg p-8', 'absent' => ['max-w-[calc(100%-2rem)]', 'p-4'], 'keep' => ['bg-popover']],
    ],
    'sheet content' => [
        '<x-ui::sheet><x-ui::sheet-content side="right" class="bg-background">Sheet</x-ui::sheet-content></x-ui::sheet>',
        'sheet-content',
        ['class' => 'bg-background', 'absent' => ['bg-popover'], 'keep' => ['data-[side=right]:right-0']],
    ],
    'drawer content' => [
        '<x-ui::drawer><x-ui::drawer-content direction="bottom" class="bg-background data-[vaul-drawer-direction=bottom]:rounded-t-none">Drawer</x-ui::drawer-content></x-ui::drawer>',
        'drawer-content',
        ['class' => 'bg-background data-[vaul-drawer-direction=bottom]:rounded-t-none', 'absent' => ['bg-popover', 'data-[vaul-drawer-direction=bottom]:rounded-t-xl'], 'keep' => ['flex-col']],
    ],
    'sidebar' => [
        '<x-ui::sidebar class="w-72 text-sidebar-foreground/80">Sidebar</x-ui::sidebar>',
        'sidebar',
        ['class' => 'w-72 text-sidebar-foreground/80', 'absent' => ['text-sidebar-foreground'], 'keep' => ['group', 'peer']],
    ],
    'select trigger' => [
        '<x-ui::select><x-ui::select-trigger class="data-[size=default]:h-12 px-8 text-base">Choose</x-ui::select-trigger></x-ui::select>',
        'select-trigger',
        ['class' => 'data-[size=default]:h-12 px-8 text-base', 'absent' => ['data-[size=default]:h-8', 'pl-2.5', 'pr-2', 'text-sm'], 'keep' => ['rounded-lg']],
    ],
    'select content' => [
        '<x-ui::select-content class="bg-background p-4">Items</x-ui::select-content>',
        'select-content',
        ['class' => 'bg-background p-4', 'absent' => ['bg-popover', 'p-1'], 'keep' => ['rounded-lg']],
    ],
    'calendar' => [
        '<x-ui::calendar class="w-96 bg-card p-6" />',
        'calendar',
        ['class' => 'w-96 bg-card p-6', 'absent' => ['w-fit', 'bg-background', 'p-2'], 'keep' => ['rounded-lg']],
    ],
    'slider' => [
        '<x-ui::slider class="w-64" />',
        'slider',
        ['class' => 'w-64', 'absent' => ['w-full'], 'keep' => ['relative', 'flex']],
    ],
    'progress' => [
        '<x-ui::progress class="h-4 w-64" value="50" />',
        'progress',
        ['class' => 'h-4 w-64', 'absent' => ['h-1', 'w-full'], 'keep' => ['bg-muted']],
    ],
    'separator' => [
        '<x-ui::separator class="bg-primary data-horizontal:h-0.5 data-horizontal:w-1/2" />',
        'separator',
        ['class' => 'bg-primary data-horizontal:h-0.5 data-horizontal:w-1/2', 'absent' => ['bg-border', 'data-horizontal:h-px', 'data-horizontal:w-full'], 'keep' => ['shrink-0']],
    ],
    'table' => [
        '<x-ui::table class="w-96 text-lg">Table</x-ui::table>',
        'table',
        ['class' => 'w-96 text-lg', 'absent' => ['w-full', 'text-sm'], 'keep' => ['caption-bottom']],
    ],
    'spinner' => [
        '<x-ui::spinner class="size-8 text-primary" />',
        'spinner',
        ['class' => 'size-8 text-primary', 'absent' => ['size-4'], 'keep' => ['animate-spin']],
    ],
    'spinner aria label' => [
        '<x-ui::spinner class="size-8" aria-label="Saving" />',
        'spinner',
        ['class' => 'size-8', 'absent' => [], 'keep' => ['animate-spin']],
    ],
    'input otp slot' => [
        '<x-ui::input-otp-slot index="0" class="size-12 text-lg" />',
        'input-otp-slot',
        ['class' => 'size-12 text-lg', 'absent' => ['size-9', 'text-sm'], 'keep' => ['border-input']],
    ],
    'carousel item' => [
        '<x-ui::carousel-item class="basis-1/2">Slide</x-ui::carousel-item>',
        'carousel-item',
        ['class' => 'basis-1/2', 'absent' => ['basis-full'], 'keep' => ['min-w-0']],
    ],
    'checkbox' => [
        '<x-ui::checkbox class="size-6 rounded-md" />',
        'checkbox',
        ['class' => 'size-6 rounded-md', 'absent' => ['size-4', 'rounded-[0.25rem]'], 'keep' => ['peer-checked:bg-primary']],
    ],
    'radio group item' => [
        '<x-ui::radio-group-item value="a" class="size-6" />',
        'radio-group-item',
        ['class' => 'size-6', 'absent' => ['size-4'], 'keep' => ['peer-checked:bg-primary']],
    ],
    'switch' => [
        '<x-ui::switch class="w-12" />',
        'switch',
        ['class' => 'w-12', 'absent' => ['w-8'], 'keep' => ['h-[1.15rem]']],
    ],
    'button link' => [
        '<x-ui::button href="/docs" class="px-8">Docs</x-ui::button>',
        'button',
        ['class' => 'px-8', 'absent' => ['px-2.5'], 'keep' => ['inline-flex']],
    ],
]);

test('real components let user classes override defaults and keep structure', function (string $template, string $slot, array $expect) {
    $html = BladeTestApp::render($template);
    $tokens = componentClassTokens($html, $slot);

    foreach (explode(' ', $expect['class']) as $class) {
        expect($tokens)->toContain($class);
    }

    foreach ($expect['absent'] as $class) {
        expect($tokens)->not->toContain($class);
    }

    foreach ($expect['keep'] as $class) {
        expect($tokens)->toContain($class);
    }
})->with('component overrides');

test('icon class prop and size prop override the default size', function () {
    $byProp = BladeTestApp::render('<x-ui::icon name="check" class="size-8" />');
    expect($byProp)->toContain('class="size-8"');
    expect($byProp)->not->toContain('size-4');

    $bySize = BladeTestApp::render('<x-ui::icon name="check" size="6" />');
    expect($bySize)->toContain('size-6');
    expect($bySize)->not->toContain('size-4');
});

test('spinner aria-label attribute overrides the default label', function () {
    $html = BladeTestApp::render('<x-ui::spinner aria-label="Saving" />');

    expect($html)->toContain('aria-label="Saving"');
    expect($html)->not->toContain('aria-label="Loading"');
});

test('spinner keeps the default label and size', function () {
    $html = BladeTestApp::render('<x-ui::spinner />');
    $tokens = componentClassTokens($html, 'spinner');

    expect($tokens)->toContain('size-4');
    expect($html)->toContain('aria-label="Loading"');
});
