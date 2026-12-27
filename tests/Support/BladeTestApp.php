<?php

namespace Tests\Support;

use BladeUI\Icons\Factory as IconFactory;
use BladeUI\Icons\IconsManifest;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Facade;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;
use Weblegko\UI\WeblegkoServiceProvider;

/**
 * Минимальная Blade-среда для рендера компонентов в тестах.
 */
final class BladeTestApp
{
    private static ?Factory $factory = null;

    private static string $views = '';

    private static string $cache = '';

    public static function boot(): Factory
    {
        if (self::$factory !== null) {
            return self::$factory;
        }

        if (! function_exists('app')) {
            require_once dirname(__DIR__, 2) . '/web/app/themes/sage/vendor/roots/acorn/src/Illuminate/Foundation/helpers.php';
        }

        $app = new class extends Container {
            public function runningInConsole(): bool
            {
                return false;
            }
        };

        Container::setInstance($app);
        $app->instance('app', $app);

        $files = new Filesystem();
        $app->instance('files', $files);

        $cache = sys_get_temp_dir() . '/weblegko-ui-blade-cache';
        $views = sys_get_temp_dir() . '/weblegko-ui-blade-views';
        @mkdir($cache, 0777, true);
        @mkdir($views, 0777, true);

        $app->instance('config', new Repository([
            'weblegko-ui' => require dirname(__DIR__, 3) . '/weblegko-ui/config/weblegko-ui.php',
            'view' => ['compiled' => $cache],
        ]));

        Facade::setFacadeApplication($app);

        self::$cache = $cache;
        self::$views = $views;

        $compiler = new BladeCompiler($files, self::$cache);
        $app->instance('blade.compiler', $compiler);

        $icons = $cache . '/icons';
        @mkdir($icons, 0777, true);
        file_put_contents($icons . '/check.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M5 12l5 5L20 7" /></svg>');
        $iconFactory = new IconFactory($files, new IconsManifest($files, $cache . '/icons-manifest.php'), null, [
            'lucide' => ['prefix' => 'lucide', 'path' => [$icons]],
        ]);
        $iconFactory->add('lucide', ['prefix' => 'lucide', 'path' => [$icons]]);
        $app->instance(IconFactory::class, $iconFactory);

        $resolver = new EngineResolver();
        $resolver->register('blade', fn() => new CompilerEngine($compiler, $files));
        $app->instance('view.engine.resolver', $resolver);

        $factory = new Factory($resolver, new FileViewFinder($files, [self::$views]), new Dispatcher($app));
        $factory->setContainer($app);
        $app->instance('view', $factory);
        $app->instance(\Illuminate\Contracts\View\Factory::class, $factory);

        $provider = new WeblegkoServiceProvider($app);
        $provider->register();
        $provider->boot();

        return self::$factory = $factory;
    }

    public static function render(string $template): string
    {
        $factory = self::boot();
        $name = 'component-' . md5($template);
        $path = self::$views . '/' . $name . '.blade.php';

        if (! is_file($path) || file_get_contents($path) !== $template) {
            file_put_contents($path, $template);
        }

        return $factory->make($name)->render();
    }
}
