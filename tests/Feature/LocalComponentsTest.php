<?php

use Weblegko\UI\Install\ComponentManager;
use Weblegko\UI\Install\LockFile;
use Weblegko\UI\Install\RegistryWriter;
use Weblegko\UI\Registry\Catalog;
use Weblegko\UI\Registry\RegistryFactory;

function playgroundComponentManager(): array
{
    $theme = dirname(__DIR__, 2) . '/web/app/themes/sage';
    $local = $theme . '/app/UI/Components';
    $lock = new LockFile($local . '/.weblegko-ui/lock.json');
    $writer = new RegistryWriter(
        $lock,
        $local,
        $theme . '/resources/js/weblegko-ui.generated.js',
        $theme . '/resources/css/weblegko-ui.generated.css',
    );

    $registry = getenv('WEBLEGKO_UI_REGISTRY_URL') ?: dirname(__DIR__, 3) . '/weblegko-registry';

    if (! str_starts_with((string) $registry, 'github:')
        && ! str_starts_with((string) $registry, 'http://')
        && ! str_starts_with((string) $registry, 'https://')
        && ! is_dir((string) $registry)) {
        $registry = sys_get_temp_dir() . '/weblegko-registry-not-present';
    }

    $manager = new ComponentManager(
        new Catalog(RegistryFactory::make((string) $registry)),
        $lock,
        $writer,
        $local,
    );

    return [$manager, $theme, $local];
}

test('Playground uses local installed components and generated assets', function () {
    [$manager, $theme, $local] = playgroundComponentManager();

    expect(is_file($local . '/Button/Button.php'))->toBeTrue()
        ->and(is_file($local . '/Button/button.blade.php'))->toBeTrue()
        ->and(is_file($local . '/Dialog/dialog.js'))->toBeTrue()
        ->and($manager->lock()->all())->not->toBeEmpty();

    $status = $manager->status();
    $names = $manager->lock()->all();

    expect($status['clean'])->toBeTrue()
        ->and($status['missing_directories'])->toBe([])
        ->and($status['missing_dependencies'])->toBe([])
        ->and($status['generated_drift'])->toBe([])
        ->and(array_key_exists('button', $names))->toBeTrue()
        ->and(array_key_exists('dialog', $names))->toBeTrue();

    $js = (string) file_get_contents($theme . '/resources/js/weblegko-ui.generated.js');
    $css = (string) file_get_contents($theme . '/resources/css/weblegko-ui.generated.css');

    expect($js)->toContain('@weblegko-ui/runtime.js')
        ->and($js)->toContain('../../app/UI/Components/Dialog/dialog.js')
        ->and($css)->toContain('../../app/UI/Components/Accordion/accordion.css');
});

test('Core package contains infrastructure only', function () {
    $theme = dirname(__DIR__, 2) . '/web/app/themes/sage';
    $package = $theme . '/vendor/weblegko/ui';

    expect(is_file($package . '/src/Components/Button.php'))->toBeFalse()
        ->and(is_file($package . '/src/Components/Dialog.php'))->toBeFalse()
        ->and(is_dir($package . '/resources/views'))->toBeFalse()
        ->and(is_dir($package . '/resources/js/components'))->toBeFalse()
        ->and(is_dir($theme . '/app/UI/Components'))->toBeTrue();

    $themeJs = (string) file_get_contents($theme . '/resources/js/app.js');
    $themeCss = (string) file_get_contents($theme . '/resources/css/app.css');

    expect($themeJs)->toContain('./weblegko-ui.generated.js')
        ->and($themeCss)->toContain('./weblegko-ui.generated.css')
        ->and($themeCss)->not->toContain('vendor/weblegko/ui/resources/views');
});
