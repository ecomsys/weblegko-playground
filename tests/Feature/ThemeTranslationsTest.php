<?php

require_once dirname(__DIR__, 2) . '/web/app/themes/sage/vendor/autoload.php';

use App\I18n\LanguageManager;

function playgroundThemeDirectory(): string
{
    return dirname(__DIR__, 2) . '/web/app/themes/sage';
}

/**
 * Минимальный парсер GNU MO: возвращает пары msgid => msgstr.
 *
 * @return array<string, string>
 */
function playgroundReadMo(string $path): array
{
    $data = file_get_contents($path);
    expect($data)->not->toBeFalse();

    $magic = unpack('V', substr($data, 0, 4))[1];
    expect($magic)->toBe(0x950412de);

    $count = unpack('V', substr($data, 8, 4))[1];
    $originalsOffset = unpack('V', substr($data, 12, 4))[1];
    $translationsOffset = unpack('V', substr($data, 16, 4))[1];
    $entries = [];

    for ($i = 0; $i < $count; $i++) {
        $originalLength = unpack('V', substr($data, $originalsOffset + $i * 8, 4))[1];
        $originalPosition = unpack('V', substr($data, $originalsOffset + $i * 8 + 4, 4))[1];
        $translationLength = unpack('V', substr($data, $translationsOffset + $i * 8, 4))[1];
        $translationPosition = unpack('V', substr($data, $translationsOffset + $i * 8 + 4, 4))[1];

        $original = substr($data, $originalPosition, $originalLength);
        $translation = substr($data, $translationPosition, $translationLength);
        $entries[$original] = $translation;
    }

    return $entries;
}

test('style.css содержит Text Domain и Domain Path темы', function () {
    $style = file_get_contents(playgroundThemeDirectory() . '/style.css');

    expect($style)->not->toBeFalse()
        ->and($style)->toMatch('/^Text Domain:\s+sage$/m')
        ->and($style)->toMatch('/^Domain Path:\s+\/languages$/m');
});

test('тема подключает load_theme_textdomain на after_setup_theme', function () {
    $setup = file_get_contents(playgroundThemeDirectory() . '/app/setup.php');

    expect($setup)->not->toBeFalse()
        ->and($setup)->toContain("add_action('after_setup_theme'")
        ->and($setup)->toContain("load_theme_textdomain('sage', get_template_directory() . '/languages')");
});

test('sage.pot содержит английские msgid и domain sage', function () {
    $potPath = playgroundThemeDirectory() . '/languages/sage.pot';
    $pot = file_get_contents($potPath);

    expect(is_file($potPath))->toBeTrue()
        ->and($pot)->not->toBeFalse()
        ->and($pot)->toContain('"X-Domain: sage\n"')
        ->and($pot)->toContain("msgid \"Continued\"\nmsgstr \"\"")
        ->and($pot)->toContain("msgid \"Primary Navigation\"\nmsgstr \"\"")
        ->and($pot)->toContain("msgid \"Primary\"\nmsgstr \"\"")
        ->and($pot)->toContain("msgid \"Footer\"\nmsgstr \"\"");
});

test('ru_RU.po хранит русские переводы при английских msgid', function () {
    $poPath = playgroundThemeDirectory() . '/languages/ru_RU.po';
    $po = file_get_contents($poPath);

    expect(is_file($poPath))->toBeTrue()
        ->and($po)->not->toBeFalse()
        ->and($po)->toContain('"Language: ru_RU\n"')
        ->and($po)->toContain("msgid \"Continued\"\nmsgstr \"Продолжение\"")
        ->and($po)->toContain("msgid \"Primary Navigation\"\nmsgstr \"Основная навигация\"")
        ->and($po)->toContain("msgid \"Primary\"\nmsgstr \"Основная\"")
        ->and($po)->toContain("msgid \"Footer\"\nmsgstr \"Подвал\"");
});

test('ru_RU.mo содержит переводы из ru_RU.po, а en_US остаётся fallback', function () {
    $languagesDirectory = playgroundThemeDirectory() . '/languages';
    $moPath = $languagesDirectory . '/ru_RU.mo';

    expect(is_file($moPath))->toBeTrue()
        ->and(file_exists($languagesDirectory . '/en_US.mo'))->toBeFalse();

    $entries = playgroundReadMo($moPath);

    expect(array_key_exists('', $entries))->toBeTrue()
        ->and($entries[''])->toContain('Language: ru_RU')
        ->and($entries['Continued'] ?? null)->toBe('Продолжение')
        ->and($entries['Primary Navigation'] ?? null)->toBe('Основная навигация')
        ->and($entries['Primary'] ?? null)->toBe('Основная')
        ->and($entries['Footer'] ?? null)->toBe('Подвал');
});

test('английские msgid остаются исходными для обоих языков конфигурации', function () {
    $manager = new LanguageManager(require playgroundThemeDirectory() . '/config/languages.php');
    $entries = playgroundReadMo(playgroundThemeDirectory() . '/languages/ru_RU.mo');

    expect($manager->locale('en'))->toBe('en_US')
        ->and($manager->locale('ru'))->toBe('ru_RU')
        ->and($entries['Primary Navigation'])->toBe('Основная навигация')
        ->and(array_key_exists('Основная навигация', $entries))->toBeFalse();
});
