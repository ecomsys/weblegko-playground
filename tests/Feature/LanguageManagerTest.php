<?php

require_once dirname(__DIR__, 2) . '/web/app/themes/sage/vendor/autoload.php';

use App\I18n\Language;
use App\I18n\LanguageManager;

function playgroundLanguageManager(): LanguageManager
{
    return new LanguageManager(require dirname(__DIR__, 2) . '/web/app/themes/sage/config/languages.php');
}

test('LanguageManager загружает языки и язык по умолчанию', function () {
    $manager = playgroundLanguageManager();

    expect(array_keys($manager->all()))->toBe(['ru', 'en'])
        ->and($manager->all()['ru'])->toBeInstanceOf(Language::class)
        ->and($manager->all()['en'])->toBeInstanceOf(Language::class)
        ->and($manager->default()->code)->toBe('ru')
        ->and($manager->defaultCode())->toBe('ru')
        ->and($manager->isSupported('ru'))->toBeTrue()
        ->and($manager->isSupported('en'))->toBeTrue()
        ->and($manager->isSupported('de'))->toBeFalse()
        ->and($manager->get('en')->locale)->toBe('en_US')
        ->and($manager->get('en')->hreflang)->toBe('en')
        ->and($manager->get('en')->ogLocale)->toBe('en_US');
});

test('LanguageManager возвращает локаль и отклоняет неизвестный язык', function () {
    $manager = playgroundLanguageManager();

    expect($manager->locale())->toBe('ru_RU')
        ->and($manager->locale('ru'))->toBe('ru_RU')
        ->and($manager->locale('en'))->toBe('en_US')
        ->and($manager->locale($manager->get('en')))->toBe('en_US');

    expect(fn() => $manager->get('de'))->toThrow(InvalidArgumentException::class);
    expect(fn() => $manager->locale('de'))->toThrow(InvalidArgumentException::class);
    expect(fn() => $manager->url('/', 'de'))->toThrow(InvalidArgumentException::class);
});

test('LanguageManager определяет язык только по пути URL', function () {
    $manager = playgroundLanguageManager();

    $cases = [
        '/' => 'ru',
        '/ru' => 'ru',
        '/ru/' => 'ru',
        '/en/' => 'en',
        '/ru/components/button/' => 'ru',
        '/en/components/button/' => 'en',
        '/components/button/' => 'ru',
        'https://ui.weblegko.ru/en/components/button/?q=arrow' => 'en',
        'https://ui.weblegko.ru/components/button/?lang=en' => 'ru',
        '/?lang=en' => 'ru',
        '/ru/components/?playground_lang=en' => 'ru',
        '/de/components/button/' => 'ru',
        '/english/components/' => 'ru',
        '/EN/components/' => 'ru',
    ];

    foreach ($cases as $url => $expected) {
        expect($manager->detect($url)->code)->toBe($expected);
    }
});

test('LanguageManager удаляет только поддерживаемый языковой префикс', function () {
    $manager = playgroundLanguageManager();

    expect($manager->stripPrefix('/'))->toBe('/')
        ->and($manager->stripPrefix('/ru'))->toBe('/')
        ->and($manager->stripPrefix('/ru/'))->toBe('/')
        ->and($manager->stripPrefix('/ru/components/button/'))->toBe('/components/button/')
        ->and($manager->stripPrefix('/en/docs/introduction'))->toBe('/docs/introduction')
        ->and($manager->stripPrefix('/components/button/'))->toBe('/components/button/')
        ->and($manager->stripPrefix('/de/components/'))->toBe('/de/components/')
        ->and($manager->stripPrefix('/russian/'))->toBe('/russian/')
        ->and($manager->stripPrefix('/ru/components/?q=arrow#top'))->toBe('/components/?q=arrow#top')
        ->and($manager->stripPrefix('https://ui.weblegko.ru/en/docs/?x=1'))->toBe('https://ui.weblegko.ru/docs/?x=1');
});

test('LanguageManager формирует URL с языковым префиксом', function () {
    $manager = playgroundLanguageManager();

    expect($manager->url('/'))->toBe('/ru/')
        ->and($manager->url('/', 'en'))->toBe('/en/')
        ->and($manager->url('/components/button/', 'ru'))->toBe('/ru/components/button/')
        ->and($manager->url('/components/button/', 'en'))->toBe('/en/components/button/')
        ->and($manager->url('/ru/components/button/', 'en'))->toBe('/en/components/button/')
        ->and($manager->url('/en/docs/introduction/?q=1#top', 'ru'))->toBe('/ru/docs/introduction/?q=1#top')
        ->and($manager->url('/components/', 'en', 'https://ui.weblegko.ru'))->toBe('https://ui.weblegko.ru/en/components/')
        ->and($manager->url('/components/', 'en', 'https://ui.weblegko.ru/'))->toBe('https://ui.weblegko.ru/en/components/');
});

test('LanguageManager переключает язык, сохраняя путь и query-параметры', function () {
    $manager = playgroundLanguageManager();

    expect($manager->switchUrl('/ru/', 'en'))->toBe('/en/')
        ->and($manager->switchUrl('/en/', 'ru'))->toBe('/ru/')
        ->and($manager->switchUrl('/ru/components/button/', 'en'))->toBe('/en/components/button/')
        ->and($manager->switchUrl('/en/docs/introduction/', 'ru'))->toBe('/ru/docs/introduction/')
        ->and($manager->switchUrl('/ru/components/icon/?q=arrow&preview=activity', 'en'))
        ->toBe('/en/components/icon/?q=arrow&preview=activity')
        ->and($manager->switchUrl('/components/button/?q=1', 'en'))->toBe('/en/components/button/?q=1')
        ->and($manager->switchUrl('https://ui.weblegko.ru/ru/docs/?x=1#top', 'en'))
        ->toBe('https://ui.weblegko.ru/en/docs/?x=1#top')
        ->and($manager->switchUrl('/', 'en'))->toBe('/en/')
        ->and($manager->switchUrl('/de/components/', 'en'))->toBe('/en/de/components/');

    expect(fn() => $manager->switchUrl('/ru/', 'de'))->toThrow(InvalidArgumentException::class);
});

test('LanguageManager формирует alternate URL для hreflang', function () {
    $manager = playgroundLanguageManager();

    expect($manager->alternates('/ru/components/button/', 'https://ui.weblegko.ru'))->toBe([
        'ru' => 'https://ui.weblegko.ru/ru/components/button/',
        'en' => 'https://ui.weblegko.ru/en/components/button/',
        'x-default' => 'https://ui.weblegko.ru/ru/components/button/',
    ]);

    expect($manager->alternates('/en/docs/?q=1'))->toBe([
        'ru' => '/ru/docs/',
        'en' => '/en/docs/',
        'x-default' => '/ru/docs/',
    ]);

    expect($manager->alternates('/'))->toBe([
        'ru' => '/ru/',
        'en' => '/en/',
        'x-default' => '/ru/',
    ]);
});

test('LanguageManager проверяет конфигурацию', function () {
    expect(fn() => new LanguageManager([]))->toThrow(InvalidArgumentException::class);
    expect(fn() => new LanguageManager(['languages' => ['ru' => ['locale' => 'ru_RU']]]))
        ->toThrow(InvalidArgumentException::class);
    expect(fn() => new LanguageManager(['default' => 'ru', 'languages' => []]))
        ->toThrow(InvalidArgumentException::class);
    expect(fn() => new LanguageManager([
        'default' => 'ru',
        'languages' => ['ru' => []],
    ]))->toThrow(InvalidArgumentException::class);
    expect(fn() => new LanguageManager([
        'default' => 'de',
        'languages' => ['ru' => ['locale' => 'ru_RU']],
    ]))->toThrow(InvalidArgumentException::class);
    expect(fn() => new LanguageManager([
        'default' => 'ru',
        'languages' => ['ru' => ['locale' => 'ru_RU', 'hreflang' => '']],
    ]))->toThrow(InvalidArgumentException::class);
});
