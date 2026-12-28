<?php

namespace App\I18n;

use InvalidArgumentException;

/**
 * Работа с языками Playground без привязки к WordPress и без чтения GET-параметров.
 *
 * Менеджер получает конфигурацию из config/languages.php и работает с путями/URL.
 * Текущий язык определяется только по первому сегменту пути URL.
 */
final class LanguageManager
{
    /**
     * @var array<string, Language>
     */
    private array $languages = [];

    private Language $default;

    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(array $config)
    {
        $languages = $config['languages'] ?? null;
        $default = $config['default'] ?? null;

        if (! is_array($languages) || $languages === []) {
            throw new InvalidArgumentException('The language configuration must contain at least one language.');
        }

        if (! is_string($default) || $default === '') {
            throw new InvalidArgumentException('The language configuration must define a default language.');
        }

        foreach ($languages as $code => $definition) {
            if (! is_string($code) || preg_match('/^[a-z]{2,3}(?:-[a-z0-9]+)*$/', $code) !== 1) {
                throw new InvalidArgumentException(sprintf('Invalid language code: %s.', (string) $code));
            }

            if (! is_array($definition)) {
                throw new InvalidArgumentException(sprintf('Language definition must be an array: %s.', $code));
            }

            $locale = $this->requiredString($definition, 'locale', $code);
            $hreflang = $this->optionalString($definition, 'hreflang', $code) ?? $code;
            $ogLocale = $this->optionalString($definition, 'og_locale', $code) ?? $locale;
            $label = $this->optionalString($definition, 'label', $code) ?? $code;
            $short = $this->optionalString($definition, 'short', $code) ?? strtoupper($code);

            $this->languages[$code] = new Language(
                code: $code,
                locale: $locale,
                hreflang: $hreflang,
                ogLocale: $ogLocale,
                label: $label,
                short: $short,
            );
        }

        if (! isset($this->languages[$default])) {
            throw new InvalidArgumentException(sprintf('The default language is not configured: %s.', $default));
        }

        $this->default = $this->languages[$default];
    }

    /**
     * @return array<string, Language>
     */
    public function all(): array
    {
        return $this->languages;
    }

    public function default(): Language
    {
        return $this->default;
    }

    public function defaultCode(): string
    {
        return $this->default->code;
    }

    public function isSupported(string $code): bool
    {
        return isset($this->languages[$code]);
    }

    public function get(string $code): Language
    {
        if (! $this->isSupported($code)) {
            throw new InvalidArgumentException(sprintf('Unsupported language: %s.', $code));
        }

        return $this->languages[$code];
    }

    /**
     * Определяет язык по первому сегменту пути URL.
     *
     * Поддерживаемый префикс имеет приоритет. Если префикса нет или он неизвестен,
     * возвращается язык по умолчанию. GET-параметры не учитываются.
     */
    public function detect(string $urlOrPath): Language
    {
        $parts = $this->splitTarget($urlOrPath);
        $segments = explode('/', ltrim($parts['path'], '/'));
        $first = $segments[0] ?? '';

        if ($first !== '' && $this->isSupported($first)) {
            return $this->get($first);
        }

        return $this->default;
    }

    /**
     * Возвращает локаль WordPress для языка.
     */
    public function locale(string|Language|null $language = null): string
    {
        return $this->resolveLanguage($language)->locale;
    }

    /**
     * Удаляет поддерживаемый языковой префикс из пути.
     *
     * Query-строка и fragment сохраняются. Неизвестный префикс не удаляется.
     */
    public function stripPrefix(string $urlOrPath): string
    {
        $parts = $this->splitTarget($urlOrPath);
        $path = $this->removeSupportedPrefix($parts['path']);

        return $this->buildTarget($parts['origin'] . $path, $parts['query'], $parts['fragment']);
    }

    /**
     * Формирует путь или абсолютный URL с языковым префиксом.
     *
     * Если baseUrl передан, возвращается абсолютный URL. Query-строка и fragment
     * из path сохраняются. Уже существующий поддерживаемый префикс заменяется.
     */
    public function url(string $path = '/', string|Language|null $language = null, ?string $baseUrl = null): string
    {
        $parts = $this->splitTarget($path);
        $resolved = $this->resolveLanguage($language);
        $localizedPath = $this->addLanguagePrefix($parts['path'], $resolved->code);

        $origin = $baseUrl !== null ? rtrim($baseUrl, '/') : $parts['origin'];

        return $this->buildTarget($origin . $localizedPath, $parts['query'], $parts['fragment']);
    }

    /**
     * Переключает язык URL, сохраняя путь, query-строку, fragment и origin.
     */
    public function switchUrl(string $url, string|Language $language): string
    {
        $parts = $this->splitTarget($url);
        $resolved = $this->resolveLanguage($language);
        $path = $this->addLanguagePrefix($parts['path'], $resolved->code);

        return $this->buildTarget($parts['origin'] . $path, $parts['query'], $parts['fragment']);
    }

    /**
     * Формирует alternate URL для hreflang и x-default.
     *
     * @return array<string, string>
     */
    public function alternates(string $path = '/', ?string $baseUrl = null): array
    {
        $parts = $this->splitTarget($path);
        $cleanPath = $this->removeSupportedPrefix($parts['path']);
        $origin = $baseUrl !== null ? rtrim($baseUrl, '/') : $parts['origin'];

        $alternates = [];

        foreach ($this->languages as $language) {
            $alternates[$language->hreflang] = $origin . $this->addLanguagePrefix($cleanPath, $language->code);
        }

        $alternates['x-default'] = $origin . $this->addLanguagePrefix($cleanPath, $this->default->code);

        return $alternates;
    }

    private function resolveLanguage(string|Language|null $language): Language
    {
        if ($language === null) {
            return $this->default;
        }

        if ($language instanceof Language) {
            return $this->get($language->code);
        }

        return $this->get($language);
    }

    private function removeSupportedPrefix(string $path): string
    {
        if ($path === '/') {
            return '/';
        }

        $segments = explode('/', ltrim($path, '/'));
        $first = $segments[0] ?? '';

        if ($first === '' || ! $this->isSupported($first)) {
            return $path;
        }

        array_shift($segments);

        $remaining = implode('/', $segments);

        if ($remaining === '') {
            return '/';
        }

        return '/' . $remaining;
    }

    private function addLanguagePrefix(string $path, string $languageCode): string
    {
        $base = $this->removeSupportedPrefix($path);

        if ($base === '/') {
            return '/' . $languageCode . '/';
        }

        return '/' . $languageCode . '/' . ltrim($base, '/');
    }

    /**
     * Разделяет строку на origin, path, query и fragment.
     *
     * @return array{origin: string, path: string, query: string, fragment: string}
     */
    private function splitTarget(string $target): array
    {
        $origin = '';
        $rest = $target;

        if (preg_match('~^([a-z][a-z0-9+.-]*://[^/?#]+|//[^/?#]+)(.*)$~i', $target, $matches) === 1) {
            $origin = $matches[1];
            $rest = $matches[2];
        }

        $fragment = '';
        $fragmentPosition = strpos($rest, '#');

        if ($fragmentPosition !== false) {
            $fragment = substr($rest, $fragmentPosition + 1);
            $rest = substr($rest, 0, $fragmentPosition);
        }

        $query = '';
        $queryPosition = strpos($rest, '?');

        if ($queryPosition !== false) {
            $query = substr($rest, $queryPosition + 1);
            $rest = substr($rest, 0, $queryPosition);
        }

        $path = $rest === '' ? '/' : $rest;

        if (! str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        $path = preg_replace('~/{2,}~', '/', $path) ?? $path;

        return [
            'origin' => $origin,
            'path' => $path,
            'query' => $query,
            'fragment' => $fragment,
        ];
    }

    private function buildTarget(string $target, string $query, string $fragment): string
    {
        if ($query !== '') {
            $target .= '?' . $query;
        }

        if ($fragment !== '') {
            $target .= '#' . $fragment;
        }

        return $target;
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function requiredString(array $definition, string $key, string $code): string
    {
        $value = $definition[$key] ?? null;

        if (! is_string($value) || $value === '') {
            throw new InvalidArgumentException(sprintf('Language "%s" must define a non-empty "%s".', $code, $key));
        }

        return $value;
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function optionalString(array $definition, string $key, string $code): ?string
    {
        if (! array_key_exists($key, $definition)) {
            return null;
        }

        $value = $definition[$key];

        if (! is_string($value) || $value === '') {
            throw new InvalidArgumentException(sprintf('Language "%s" must define a non-empty "%s".', $code, $key));
        }

        return $value;
    }
}
