<?php

namespace App\Support;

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

        return $base ? rtrim($base, '/') : rtrim(home_url('/'), '/');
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
