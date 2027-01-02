<?php

namespace App\Support;

/**
 * Ранжирование результатов поиска иконок Lucide.
 *
 * Порядок приоритетов:
 * 1. Название начинается с запроса.
 * 2. Запрос совпадает с началом отдельного слова в названии.
 * 3. Остальные substring-совпадения.
 *
 * Внутри одного приоритета сохраняется алфавитный порядок.
 */
final class IconSearch
{
    /**
     * @param  array<int, string>  $icons
     * @return array<int, string>
     */
    public static function rank(array $icons, string $query): array
    {
        $query = mb_strtolower(trim($query));

        if ($query === '') {
            return array_values($icons);
        }

        $matched = [];

        foreach (array_values($icons) as $index => $name) {
            $lowerName = mb_strtolower((string) $name);

            if (! str_contains($lowerName, $query)) {
                continue;
            }

            $matched[] = [
                'name' => (string) $name,
                'index' => $index,
                'tier' => self::tier($lowerName, $query),
            ];
        }

        usort($matched, static function (array $a, array $b): int {
            if ($a['tier'] !== $b['tier']) {
                return $a['tier'] <=> $b['tier'];
            }

            $compare = strcmp($a['name'], $b['name']);

            if ($compare !== 0) {
                return $compare;
            }

            return $a['index'] <=> $b['index'];
        });

        return array_column($matched, 'name');
    }

    private static function tier(string $name, string $query): int
    {
        if (str_starts_with($name, $query)) {
            return 1;
        }

        foreach (preg_split('/[^a-z0-9]+/', $name) as $word) {
            if ($word !== '' && str_starts_with($word, $query)) {
                return 2;
            }
        }

        return 3;
    }
}
