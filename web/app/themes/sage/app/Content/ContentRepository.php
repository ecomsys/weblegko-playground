<?php

namespace App\Content;

use App\I18n\LanguageManager;
use App\Routing\PlaygroundRouter;

/**
 * Каталоги локализованного контента Playground.
 *
 * Контент хранится в resources/content/{language}/... в виде PHP-массивов.
 * Английский язык (en) является исходным и резервным: отсутствующие ключи
 * берутся из английского каталога. Технические данные и код в каталоги не
 * попадают.
 */
final class ContentRepository
{
    public const SOURCE_LANGUAGE = 'en';

    /**
     * @var array<string, array<string, mixed>>
     */
    private array $cache = [];

    private ?string $forcedLanguage = null;

    public function __construct(
        private readonly LanguageManager $languages,
        private readonly PlaygroundRouter $router,
        private readonly string $basePath,
    ) {}

    /**
     * Вернуть копию репозитория с явно заданным языком (для тестов/утилит).
     */
    public function forLanguage(string $languageCode): self
    {
        $clone = clone $this;
        $clone->forcedLanguage = $languageCode;
        $clone->cache = [];

        return $clone;
    }

    public function currentLanguage(): string
    {
        return $this->forcedLanguage ?? $this->router->currentLanguageCode();
    }

    public function sourceLanguage(): string
    {
        return self::SOURCE_LANGUAGE;
    }

    /**
     * @return array<string, mixed>
     */
    public function demo(string $slug): array
    {
        return $this->merged('demos', $slug);
    }

    /**
     * @return array<string, mixed>
     */
    public function docs(string $slug): array
    {
        return $this->merged('docs', $slug);
    }

    public function hasDocs(string $slug): bool
    {
        return $this->hasFile(self::SOURCE_LANGUAGE, 'docs', $slug);
    }

    /**
     * @return array<string, mixed>
     */
    public function page(string $slug): array
    {
        return $this->merged('pages', $slug);
    }

    /**
     * @return array<string, mixed>
     */
    public function navigation(): array
    {
        return $this->mergedFile('navigation');
    }

    public function groupLabel(string $group): string
    {
        $navigation = $this->navigation();

        return (string) ($navigation['groups'][$group] ?? $group);
    }

    public function docLabel(string $slug, string $fallback = ''): string
    {
        $navigation = $this->navigation();

        return (string) ($navigation['docs'][$slug] ?? ($fallback !== '' ? $fallback : $slug));
    }

    /**
     * Языконезависимые примеры кода. Ключи общие для всех языков.
     *
     * @return array<string, string>
     */
    public function snippets(string $group): array
    {
        $path = $this->basePath . '/code/' . $group . '.php';

        if (! is_file($path)) {
            return [];
        }

        $data = require $path;

        return is_array($data) ? $data : [];
    }

    /**
     * Добавить к техническим строкам API локализованные описания.
     *
     * @param  array<string, mixed>  $api
     * @return array{title: string, description: string, props: list<array<int, mixed>>, events: list<array<int, mixed>>, slots: list<array<int, mixed>>, notes: ?string}
     */
    public function localizeApi(string $slug, string $title, array $api): array
    {
        $localized = $this->demo($slug)['api'][$title] ?? [];

        $localized = is_array($localized) ? $localized : [];
        $localizedProps = is_array($localized['props'] ?? null) ? $localized['props'] : [];
        $localizedEvents = is_array($localized['events'] ?? null) ? $localized['events'] : [];
        $localizedSlots = is_array($localized['slots'] ?? null) ? $localized['slots'] : [];

        $props = [];
        foreach (($api['props'] ?? []) as $row) {
            $row = array_values((array) $row);
            $row[3] = $localizedProps[$row[0] ?? ''] ?? ($row[3] ?? '');
            $props[] = $row;
        }

        $events = [];
        foreach (($api['events'] ?? []) as $row) {
            $row = array_values((array) $row);
            $row[2] = $localizedEvents[$row[0] ?? ''] ?? ($row[2] ?? '');
            $events[] = $row;
        }

        $slots = [];
        foreach (($api['slots'] ?? []) as $row) {
            $row = array_values((array) $row);
            $row[1] = $localizedSlots[$row[0] ?? ''] ?? ($row[1] ?? '');
            $slots[] = $row;
        }

        return [
            'title' => $title,
            'description' => (string) ($localized['description'] ?? ($api['description'] ?? '')),
            'props' => $props,
            'events' => $events,
            'slots' => $slots,
            'notes' => isset($localized['notes'])
                ? (string) $localized['notes']
                : (isset($api['notes']) ? (string) $api['notes'] : null),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function merged(string $type, string $slug): array
    {
        $source = $this->loadFile(self::SOURCE_LANGUAGE, $type, $slug);
        $current = $this->loadFile($this->currentLanguage(), $type, $slug);

        return $this->merge($source, $current);
    }

    /**
     * @return array<string, mixed>
     */
    private function mergedFile(string $name): array
    {
        $source = $this->loadFile(self::SOURCE_LANGUAGE, null, $name);
        $current = $this->loadFile($this->currentLanguage(), null, $name);

        return $this->merge($source, $current);
    }

    /**
     * @return array<string, mixed>
     */
    private function loadFile(string $language, ?string $type, string $name): array
    {
        $cacheKey = implode('/', array_filter([$language, $type, $name]));
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $path = $this->path($language, $type, $name);
        if (! is_file($path)) {
            return $this->cache[$cacheKey] = [];
        }

        $data = require $path;

        return $this->cache[$cacheKey] = is_array($data) ? $data : [];
    }

    private function hasFile(string $language, string $type, string $name): bool
    {
        return is_file($this->path($language, $type, $name));
    }

    private function path(string $language, ?string $type, string $name): string
    {
        return $this->basePath
            . '/' . $language
            . ($type !== null ? '/' . $type : '')
            . '/' . $name . '.php';
    }

    /**
     * Рекурсивное заполнение пропусков значениями исходного языка.
     *
     * @param  array<string|int, mixed>  $base
     * @param  array<string|int, mixed>  $override
     * @return array<string|int, mixed>
     */
    private function merge(array $base, array $override): array
    {
        foreach ($override as $key => $value) {
            if (is_array($value) && isset($base[$key]) && is_array($base[$key])) {
                $base[$key] = $this->merge($base[$key], $value);
            } elseif ($value !== null && $value !== '' && $value !== []) {
                $base[$key] = $value;
            } elseif (! array_key_exists($key, $base)) {
                $base[$key] = $value;
            }
        }

        return $base;
    }
}
