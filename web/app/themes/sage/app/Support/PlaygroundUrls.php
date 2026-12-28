<?php

namespace App\Support;

use App\I18n\LanguageManager;
use App\Routing\PlaygroundRouter;

/**
 * Единый источник построения URL документации и каталога компонентов Playground.
 *
 * Все пути страниц задаются в config/playground.php; здесь только подстановка
 * параметров и выбор базового URL (home_url() локально или PLAYGROUND_DOCS_URL).
 */
class PlaygroundUrls
{
    public static function base(): string
    {
        $base = config('playground.docs_base_url');

        if ($base) {
            return rtrim($base, '/');
        }

        $home = home_url('/');

        if (function_exists('app') && app()->bound(PlaygroundRouter::class) && app()->bound(LanguageManager::class)) {
            $localized = app(LanguageManager::class)->url('/', app(PlaygroundRouter::class)->currentLanguage(), $home);

            return rtrim($localized, '/');
        }

        return rtrim($home, '/');
    }

    public static function path(string $key, array $params = []): string
    {
        $template = config("playground.paths.{$key}", '/');

        foreach ($params as $name => $value) {
            $template = str_replace('{' . $name . '}', $value, $template);
        }

        return $template;
    }

    public static function url(string $key, array $params = []): string
    {
        return self::base() . self::path($key, $params);
    }

    public static function home(): string
    {
        return self::url('home');
    }

    public static function components(): string
    {
        return self::url('components');
    }

    public static function component(string $slug): string
    {
        return self::url('component', ['slug' => $slug]);
    }

    public static function docs(string $section): string
    {
        return self::url('docs', ['section' => $section]);
    }
}
