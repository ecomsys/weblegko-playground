<?php

require_once dirname(__DIR__, 2) . '/web/app/themes/sage/vendor/autoload.php';

use App\I18n\LanguageManager;
use App\Routing\PlaygroundRouter;
use App\Seo\SeoMetadata;
use App\Seo\Sitemap;

/**
 * Состояние лёгких заглушек WordPress для тестов роутера.
 */
final class PlaygroundRouterTestState
{
    public static bool $admin = false;

    public static bool $ajax = false;

    public static bool $cron = false;

    public static bool $rest = false;

    public static bool $notFound = false;

    public static bool $singular = false;

    public static ?object $queriedObject = null;

    /**
     * @var array<string, mixed>
     */
    public static array $options = [];

    /**
     * @var array<int, string>
     */
    public static array $pageUris = [];

    /**
     * @var list<object>
     */
    public static array $pages = [];

    /**
     * @var array<string, int>
     */
    public static array $postIds = [];

    /**
     * @var array<string, list<array{0: mixed, 1: int, 2: int}>>
     */
    public static array $filters = [];

    /**
     * @var array<string, list<array{0: mixed, 1: int, 2: int}>>
     */
    public static array $actions = [];

    /**
     * @var array{0: string, 1: int, 2: mixed}|null
     */
    public static ?array $redirect = null;

    public static function reset(): void
    {
        self::$admin = false;
        self::$ajax = false;
        self::$cron = false;
        self::$rest = false;
        self::$notFound = false;
        self::$singular = false;
        self::$queriedObject = null;
        self::$options = [];
        self::$pageUris = [];
        self::$pages = [];
        self::$postIds = [];
        self::$filters = [];
        self::$actions = [];
        self::$redirect = null;

        $_GET = [];
        $_POST = [];
        $_SERVER['REQUEST_URI'] = '/';
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['QUERY_STRING'] = '';
    }
}

if (! function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $acceptedArgs = 1)
    {
        PlaygroundRouterTestState::$filters[$hook][] = [$callback, $priority, $acceptedArgs];

        return true;
    }
}

if (! function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $acceptedArgs = 1)
    {
        PlaygroundRouterTestState::$actions[$hook][] = [$callback, $priority, $acceptedArgs];

        return true;
    }
}

if (! function_exists('is_admin')) {
    function is_admin()
    {
        return PlaygroundRouterTestState::$admin;
    }
}

if (! function_exists('wp_doing_ajax')) {
    function wp_doing_ajax()
    {
        return PlaygroundRouterTestState::$ajax;
    }
}

if (! function_exists('wp_doing_cron')) {
    function wp_doing_cron()
    {
        return PlaygroundRouterTestState::$cron;
    }
}

if (! function_exists('wp_is_serving_rest_request')) {
    function wp_is_serving_rest_request()
    {
        return PlaygroundRouterTestState::$rest;
    }
}

if (! function_exists('wp_parse_url')) {
    function wp_parse_url($url, $component = -1)
    {
        return $component === -1 ? parse_url($url) : parse_url($url, $component);
    }
}

if (! function_exists('home_url')) {
    function home_url($path = '')
    {
        $base = 'https://example.test';

        if ($path === '') {
            return $base;
        }

        return $base . '/' . ltrim((string) $path, '/');
    }
}

if (! function_exists('get_option')) {
    function get_option($option, $default = false)
    {
        return array_key_exists($option, PlaygroundRouterTestState::$options)
            ? PlaygroundRouterTestState::$options[$option]
            : $default;
    }
}

if (! function_exists('is_404')) {
    function is_404()
    {
        return PlaygroundRouterTestState::$notFound;
    }
}

if (! function_exists('url_to_postid')) {
    function url_to_postid($url)
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        return PlaygroundRouterTestState::$postIds[$path] ?? 0;
    }
}

if (! function_exists('wp_safe_redirect')) {
    function wp_safe_redirect($location, $status = 302, $x_redirect_by = true)
    {
        PlaygroundRouterTestState::$redirect = [$location, $status, $x_redirect_by];

        return true;
    }
}

if (! function_exists('is_singular')) {
    function is_singular($postTypes = '')
    {
        if (! PlaygroundRouterTestState::$singular || ! is_object(PlaygroundRouterTestState::$queriedObject)) {
            return false;
        }

        if ($postTypes === '' || $postTypes === []) {
            return true;
        }

        $types = is_array($postTypes) ? $postTypes : [$postTypes];

        return in_array(PlaygroundRouterTestState::$queriedObject->post_type ?? '', $types, true);
    }
}

if (! function_exists('get_queried_object')) {
    function get_queried_object()
    {
        return PlaygroundRouterTestState::$queriedObject;
    }
}

if (! function_exists('get_page_uri')) {
    function get_page_uri($post)
    {
        $id = is_object($post) ? ($post->ID ?? 0) : (int) $post;

        return PlaygroundRouterTestState::$pageUris[(int) $id] ?? '';
    }
}

if (! function_exists('get_posts')) {
    function get_posts($args = [])
    {
        return PlaygroundRouterTestState::$pages;
    }
}

if (! function_exists('wp_sitemaps_get_max_urls')) {
    function wp_sitemaps_get_max_urls($objectType)
    {
        return 2000;
    }
}

if (! function_exists('esc_attr')) {
    function esc_attr($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
    }
}

if (! function_exists('esc_url')) {
    function esc_url($url)
    {
        return htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');
    }
}

function playgroundRouterForTest(): PlaygroundRouter
{
    $languageManager = new LanguageManager(
        require dirname(__DIR__, 2) . '/web/app/themes/sage/config/languages.php',
    );

    $router = new PlaygroundRouter($languageManager);
    $router->boot();

    return $router;
}

function seoMetadataForTest(): SeoMetadata
{
    $languageManager = new LanguageManager(
        require dirname(__DIR__, 2) . '/web/app/themes/sage/config/languages.php',
    );

    $router = new PlaygroundRouter($languageManager);
    $router->boot();

    $seo = new SeoMetadata(
        $languageManager,
        $router,
        require dirname(__DIR__, 2) . '/web/app/themes/sage/config/seo.php',
    );
    $seo->boot();

    return $seo;
}

function sitemapForTest(): Sitemap
{
    $languageManager = new LanguageManager(
        require dirname(__DIR__, 2) . '/web/app/themes/sage/config/languages.php',
    );

    $router = new PlaygroundRouter($languageManager);
    $router->boot();

    $seo = new SeoMetadata(
        $languageManager,
        $router,
        require dirname(__DIR__, 2) . '/web/app/themes/sage/config/seo.php',
    );
    $seo->boot();

    $sitemap = new Sitemap($languageManager, $seo);
    $sitemap->boot();

    return $sitemap;
}

beforeEach(function () {
    PlaygroundRouterTestState::reset();
});

test('язык запроса определяется по первому сегменту URL', function () {
    $cases = [
        '/ru/' => 'ru',
        '/ru/components/button/' => 'ru',
        '/en/' => 'en',
        '/en/components/button/' => 'en',
        '/en?q=1' => 'en',
        '/components/button/' => 'ru',
        '/' => 'ru',
    ];

    foreach ($cases as $url => $expected) {
        $_SERVER['REQUEST_URI'] = $url;

        $router = playgroundRouterForTest();

        expect($router->currentLanguage()->code)->toBe($expected)
            ->and($router->currentLanguageCode())->toBe($expected);
    }
});

test('GET-параметр playground_lang не определяет язык', function () {
    $_GET = ['playground_lang' => 'en'];
    $_SERVER['REQUEST_URI'] = '/ru/components/button/';

    $router = playgroundRouterForTest();

    expect($router->currentLanguageCode())->toBe('ru')
        ->and($router->filterRequest(['pagename' => 'components/button']))
        ->toMatchArray(['playground_lang' => 'ru']);

    $_GET = ['playground_lang' => 'ru'];
    $_SERVER['REQUEST_URI'] = '/en/';

    $router = playgroundRouterForTest();

    expect($router->currentLanguageCode())->toBe('en')
        ->and($router->filterRequest([]))->toBe(['playground_lang' => 'en']);

    $_GET = ['playground_lang' => 'en'];
    $_SERVER['REQUEST_URI'] = '/components/button/';

    $router = playgroundRouterForTest();
    $query = $router->filterRequest(['pagename' => 'components/button']);

    expect($router->currentLanguageCode())->toBe('ru')
        ->and(array_key_exists('playground_lang', $query))->toBeFalse()
        ->and($query['pagename'])->toBe('components/button')
        ->and($router->registerQueryVar(['p']))->toBe(['p', 'playground_lang']);
});

test('неизвестный языковой префикс даёт 404 и не проходит в canonical', function () {
    foreach (['/de/components/button/', '/EN/components/button/'] as $url) {
        $_SERVER['REQUEST_URI'] = $url;

        $router = playgroundRouterForTest();

        expect($router->filterRequest(['pagename' => 'components/button']))
            ->toBe(['error' => '404'])
            ->and($router->filterRedirectCanonical(
                'https://example.test/components/button/',
                'https://example.test' . $url,
            ))->toBeFalse();
    }
});

test('permalink WordPress Pages локализуется по языку запроса', function () {
    $_SERVER['REQUEST_URI'] = '/en/components/button/';

    $router = playgroundRouterForTest();

    expect($router->filterPageLink('https://example.test/components/button/', 17, false))
        ->toBe('https://example.test/en/components/button/')
        ->and($router->filterPageLink('https://example.test/ru/components/button/', 17, false))
        ->toBe('https://example.test/en/components/button/')
        ->and($router->filterPageLink('https://example.test/', 5, false))
        ->toBe('https://example.test/en/');

    $_SERVER['REQUEST_URI'] = '/ru/docs/introduction/';

    $router = playgroundRouterForTest();

    expect($router->filterPageLink('https://example.test/en/docs/introduction/', 87, false))
        ->toBe('https://example.test/ru/docs/introduction/');
});

test('локализация URL сохраняет query string и fragment', function () {
    $_SERVER['REQUEST_URI'] = '/en/components/button/';

    $router = playgroundRouterForTest();

    expect($router->filterPageLink(
        'https://example.test/components/button/?q=arrow&preview=activity#api',
        17,
    ))->toBe('https://example.test/en/components/button/?q=arrow&preview=activity#api')
        ->and($router->filterPageLink('https://example.test/?s=button', 5))
        ->toBe('https://example.test/en/?s=button')
        ->and($router->filterRedirectCanonical(
            'https://example.test/components/button/?q=arrow#api',
            'https://example.test/en/components/button/?q=arrow#api',
        ))->toBe('https://example.test/en/components/button/?q=arrow#api');
});

test('admin, REST и AJAX исключены из локализации', function () {
    $link = 'https://example.test/components/button/?q=1';

    $assertExcluded = function () use ($link): void {
        $_SERVER['REQUEST_URI'] = '/en/components/button/';

        $router = playgroundRouterForTest();

        expect($router->filterPageLink($link, 17))->toBe($link)
            ->and($router->filterRequest(['pagename' => 'components/button']))
            ->toBe(['pagename' => 'components/button']);
    };

    PlaygroundRouterTestState::$admin = true;
    $assertExcluded();

    PlaygroundRouterTestState::reset();
    PlaygroundRouterTestState::$ajax = true;
    $assertExcluded();

    PlaygroundRouterTestState::reset();
    $_GET['rest_route'] = '/wp/v2/pages/17';
    $assertExcluded();

    PlaygroundRouterTestState::reset();
    PlaygroundRouterTestState::$rest = true;
    $assertExcluded();
});

test('служебный путь wp-json не считается неизвестным языковым префиксом', function () {
    $_SERVER['REQUEST_URI'] = '/wp-json/';

    $router = playgroundRouterForTest();

    expect($router->filterRequest(['rest_route' => '/']))
        ->toBe(['rest_route' => '/']);
});

test('canonical не удаляет языковой префикс и не переключает язык', function () {
    $_SERVER['REQUEST_URI'] = '/en/components/button/';

    $router = playgroundRouterForTest();

    expect($router->filterRedirectCanonical(
        'https://example.test/components/button/',
        'https://example.test/en/components/button/',
    ))->toBe('https://example.test/en/components/button/')
        ->and($router->filterRedirectCanonical(
            'https://example.test/ru/components/button/',
            'https://example.test/en/components/button/',
        ))->toBe('https://example.test/en/components/button/');

    $_SERVER['REQUEST_URI'] = '/ru/docs/introduction/';

    $router = playgroundRouterForTest();

    expect($router->filterRedirectCanonical(
        'https://example.test/docs/introduction/',
        'https://example.test/ru/docs/introduction/',
    ))->toBe('https://example.test/ru/docs/introduction/');

    $_SERVER['REQUEST_URI'] = '/en/';

    $router = playgroundRouterForTest();

    expect($router->filterRedirectCanonical('https://example.test/', 'http://example.test/en/'))
        ->toBeFalse()
        ->and($router->filterRedirectCanonical('http://example.test/en', 'http://example.test/en'))
        ->toBe('http://example.test/en/');

    $_SERVER['REQUEST_URI'] = '/ru/';

    $router = playgroundRouterForTest();

    expect($router->filterRedirectCanonical('https://example.test/', 'http://example.test/ru/'))
        ->toBeFalse();
});

test('boot подключает хуки determine_locale и locale', function () {
    $_SERVER['REQUEST_URI'] = '/ru/';

    playgroundRouterForTest();

    expect(isset(PlaygroundRouterTestState::$filters['determine_locale']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$filters['locale']))->toBeTrue();
});

test('locale переключается по языку URL на фронтенде', function () {
    $cases = [
        '/ru/' => 'ru_RU',
        '/ru/components/button/' => 'ru_RU',
        '/en/' => 'en_US',
        '/en/components/button/' => 'en_US',
        '/components/button/' => 'ru_RU',
    ];

    foreach ($cases as $url => $expected) {
        $_SERVER['REQUEST_URI'] = $url;

        $router = playgroundRouterForTest();

        expect($router->filterDetermineLocale('de_DE'))->toBe($expected)
            ->and($router->filterLocale('de_DE'))->toBe($expected);
    }
});

test('locale не подменяется для служебных запросов', function () {
    $assertPreserved = function (string $url = '/ru/components/button/'): void {
        $_SERVER['REQUEST_URI'] = $url;

        $router = playgroundRouterForTest();

        expect($router->filterDetermineLocale('fr_FR'))->toBe('fr_FR')
            ->and($router->filterLocale('fr_FR'))->toBe('fr_FR');
    };

    PlaygroundRouterTestState::$admin = true;
    $assertPreserved();

    PlaygroundRouterTestState::reset();
    PlaygroundRouterTestState::$ajax = true;
    $assertPreserved();

    PlaygroundRouterTestState::reset();
    PlaygroundRouterTestState::$cron = true;
    $assertPreserved();

    PlaygroundRouterTestState::reset();
    $_GET['rest_route'] = '/';
    $assertPreserved();

    PlaygroundRouterTestState::reset();
    PlaygroundRouterTestState::$rest = true;
    $assertPreserved();

    PlaygroundRouterTestState::reset();
    $assertPreserved('/wp-json/');

    PlaygroundRouterTestState::reset();
    $assertPreserved('/wp/wp-login.php');
});

test('переключатель сохраняет путь, query string и активный язык', function () {
    PlaygroundRouterTestState::$postIds = [
        '/components/' => 16,
        '/components/button/' => 17,
        '/docs/introduction/' => 87,
    ];

    $_SERVER['REQUEST_URI'] = '/ru/components/button/?tab=api&x=1';

    $router = playgroundRouterForTest();
    $links = $router->languageSwitcherLinks();

    expect($links['ru']['url'])->toBe('https://example.test/ru/components/button/?tab=api&x=1')
        ->and($links['en']['url'])->toBe('https://example.test/en/components/button/?tab=api&x=1')
        ->and($links['ru']['active'])->toBeTrue()
        ->and($links['en']['active'])->toBeFalse()
        ->and($links['ru']['short'])->toBe('RU')
        ->and($links['en']['short'])->toBe('EN')
        ->and($links['ru']['label'])->toBe('Русский')
        ->and($links['en']['label'])->toBe('English');

    $links = $router->languageSwitcherLinks('https://example.test/en/docs/introduction/?q=1');

    expect($links['ru']['url'])->toBe('https://example.test/ru/docs/introduction/?q=1')
        ->and($links['en']['url'])->toBe('https://example.test/en/docs/introduction/?q=1')
        ->and($links['en']['active'])->toBeTrue();
});

test('переключатель не создаёт двойной языковой префикс', function () {
    PlaygroundRouterTestState::$postIds = ['/components/button/' => 17];

    $router = playgroundRouterForTest();

    expect($router->languageSwitcherUrl('en', 'https://example.test/ru/en/components/button/'))
        ->toBe('https://example.test/en/components/button/')
        ->and($router->languageSwitcherUrl('ru', 'https://example.test/en/ru/components/button/?q=1'))
        ->toBe('https://example.test/ru/components/button/?q=1');
});

test('переключатель ведёт на главную выбранного языка, если страница недоступна', function () {
    $router = playgroundRouterForTest();

    expect($router->languageSwitcherUrl('en', 'https://example.test/ru/does-not-exist/?q=1'))
        ->toBe('https://example.test/en/')
        ->and($router->languageSwitcherUrl('ru', 'https://example.test/en/does-not-exist/'))
        ->toBe('https://example.test/ru/')
        ->and($router->languageSwitcherUrl('en', '/ru/does-not-exist/?q=1'))
        ->toBe('/en/')
        ->and($router->languageSwitcherUrl('en', 'https://example.test/ru/'))
        ->toBe('https://example.test/en/');
});

test('главные /ru/ и /en/ получают query главной и правила rewrite', function () {
    $rules = ['^components/([^/]+)/?$' => 'index.php?pagename=components/$matches[1]'];

    $_SERVER['REQUEST_URI'] = '/ru/';

    $router = playgroundRouterForTest();
    $filtered = $router->filterRewriteRules($rules);

    expect(array_key_exists('^ru/?$', $filtered))->toBeTrue()
        ->and($filtered['^ru/?$'] ?? null)->toBe('index.php?playground_lang=ru')
        ->and($filtered['^en/?$'] ?? null)->toBe('index.php?playground_lang=en')
        ->and($filtered['^ru/components/([^/]+)/?$'] ?? null)
        ->toBe('index.php?playground_lang=ru&pagename=components/$matches[1]')
        ->and($filtered['^components/([^/]+)/?$'] ?? null)->toBe($rules['^components/([^/]+)/?$']);

    PlaygroundRouterTestState::$options = ['show_on_front' => 'page', 'page_on_front' => 5];

    foreach (['/ru/' => 'ru', '/en/' => 'en'] as $url => $language) {
        $_SERVER['REQUEST_URI'] = $url;

        $router = playgroundRouterForTest();
        $query = $router->filterRequest([]);

        expect($router->currentLanguageCode())->toBe($language)
            ->and($query['playground_lang'] ?? null)->toBe($language)
            ->and($query['page_id'] ?? null)->toBe(5);
    }

    $_SERVER['REQUEST_URI'] = '/en/?s=button';

    $router = playgroundRouterForTest();
    $query = $router->filterRequest(['s' => 'button']);

    expect($query['playground_lang'] ?? null)->toBe('en')
        ->and($query['page_id'] ?? null)->toBeNull()
        ->and($query['s'] ?? null)->toBe('button');
});

test('SEO-конфиг содержит отдельные метаданные для всех 83 страниц', function () {
    $pages = require dirname(__DIR__, 2) . '/web/app/themes/sage/config/seo.php';
    $pages = $pages['pages'];

    expect($pages)->toHaveCount(83);

    $titles = ['ru' => [], 'en' => []];
    $descriptions = ['ru' => [], 'en' => []];

    foreach ($pages as $pageKey => $metadata) {
        foreach (['ru', 'en'] as $language) {
            $title = $metadata[$language]['title'] ?? '';
            $description = $metadata[$language]['description'] ?? '';

            expect($title)->toBeString()
                ->and(trim($title))->not->toBe('')
                ->and($description)->toBeString()
                ->and(trim($description))->not->toBe('');

            $titles[$language][] = $title;
            $descriptions[$language][] = $description;
        }

        expect($metadata['ru']['title'])->not->toBe($metadata['en']['title'])
            ->and($metadata['ru']['description'])->not->toBe($metadata['en']['description']);
    }

    expect(array_values(array_unique($titles['ru'])))->toHaveCount(83)
        ->and(array_values(array_unique($titles['en'])))->toHaveCount(83)
        ->and(array_values(array_unique($descriptions['ru'])))->toHaveCount(83)
        ->and(array_values(array_unique($descriptions['en'])))->toHaveCount(83);

    expect($pages['components/button']['ru']['title'])->toContain('Button')
        ->and($pages['components/button']['en']['title'])->toContain('Button')
        ->and($pages['docs/introduction']['ru']['title'])->toContain('Введение');
});

test('SEO canonical содержит языковой префикс, не содержит query и учитывает trailing slash', function () {
    $_SERVER['REQUEST_URI'] = '/ru/components/button/?foo=bar';

    $seo = seoMetadataForTest();

    expect($seo->canonicalUrlFor('components/button', 'ru', 'https://example.test/', '/%postname%/'))
        ->toBe('https://example.test/ru/components/button/')
        ->and($seo->canonicalUrlFor('components/button', 'en', 'https://example.test/', '/%postname%/'))
        ->toBe('https://example.test/en/components/button/')
        ->and($seo->canonicalUrlFor('playground', 'en', 'https://example.test/', '/%postname%/'))
        ->toBe('https://example.test/en/')
        ->and($seo->canonicalUrlFor('components/button', 'ru', 'https://example.test/', '/%postname%'))
        ->toBe('https://example.test/ru/components/button');

    PlaygroundRouterTestState::$singular = true;
    PlaygroundRouterTestState::$queriedObject = (object) ['ID' => 17, 'post_type' => 'page'];
    PlaygroundRouterTestState::$pageUris = [17 => 'components/button'];
    PlaygroundRouterTestState::$options = ['permalink_structure' => '/%postname%/'];

    $_SERVER['REQUEST_URI'] = '/en/components/button/?foo=bar';

    $seo = seoMetadataForTest();

    expect($seo->filterCanonicalUrl(
        'https://example.test/components/button/?foo=bar#api',
        (object) ['ID' => 17, 'post_type' => 'page'],
    ))->toBe('https://example.test/en/components/button/');
});

test('SEO hreflang содержит ru, en, x-default и взаимные абсолютные ссылки', function () {
    $seo = seoMetadataForTest();

    expect($seo->hreflangLinksFor('components/button', 'https://example.test/'))->toBe([
        'ru' => 'https://example.test/ru/components/button/',
        'en' => 'https://example.test/en/components/button/',
        'x-default' => 'https://example.test/ru/components/button/',
    ])->and($seo->hreflangLinksFor('playground', 'https://example.test/'))->toBe([
        'ru' => 'https://example.test/ru/',
        'en' => 'https://example.test/en/',
        'x-default' => 'https://example.test/ru/',
    ]);
});

test('SEO title и head выводят метаданные страницы, а для 404 ничего не выводят', function () {
    PlaygroundRouterTestState::$singular = true;
    PlaygroundRouterTestState::$queriedObject = (object) ['ID' => 17, 'post_type' => 'page'];
    PlaygroundRouterTestState::$pageUris = [17 => 'components/button'];
    PlaygroundRouterTestState::$options = ['permalink_structure' => '/%postname%/'];
    $_SERVER['REQUEST_URI'] = '/ru/components/button/?foo=bar';

    $seo = seoMetadataForTest();

    expect($seo->filterDocumentTitleParts(['title' => 'Core', 'site' => 'Playground']))
        ->toBe(['title' => 'Button — компонент Weblegko UI']);

    ob_start();
    $seo->renderHead();
    $html = ob_get_clean();

    expect($html)
        ->toContain('<meta name="description" content="Button: кнопка действия и ссылка. Примеры использования, свойства и API Reference компонента Weblegko UI." />')
        ->toContain('<link rel="alternate" hreflang="ru" href="https://example.test/ru/components/button/" />')
        ->toContain('<link rel="alternate" hreflang="en" href="https://example.test/en/components/button/" />')
        ->toContain('<link rel="alternate" hreflang="x-default" href="https://example.test/ru/components/button/" />')
        ->toContain('<meta property="og:title" content="Button — компонент Weblegko UI" />')
        ->toContain('<meta property="og:description" content="Button: кнопка действия и ссылка. Примеры использования, свойства и API Reference компонента Weblegko UI." />')
        ->toContain('<meta property="og:url" content="https://example.test/ru/components/button/" />')
        ->toContain('<meta property="og:locale" content="ru_RU" />')
        ->toContain('<meta property="og:locale:alternate" content="en_US" />');

    expect(substr_count($html, 'hreflang='))->toBe(3)
        ->and(substr_count($html, 'property="og:'))->toBe(5);

    PlaygroundRouterTestState::reset();
    PlaygroundRouterTestState::$notFound = true;
    $_SERVER['REQUEST_URI'] = '/ru/does-not-exist/';

    $seo = seoMetadataForTest();

    expect($seo->filterDocumentTitleParts(['title' => 'Page not found']))
        ->toBe(['title' => 'Page not found'])
        ->and($seo->filterCanonicalUrl(
            'https://example.test/ru/does-not-exist/',
            (object) ['ID' => 999, 'post_type' => 'page'],
        ))->toBe('https://example.test/ru/does-not-exist/');

    ob_start();
    $seo->renderHead();

    expect(ob_get_clean())->toBe('');
});

test('SEO boot подключает document_title_parts, get_canonical_url и wp_head', function () {
    $_SERVER['REQUEST_URI'] = '/ru/';

    seoMetadataForTest();

    expect(isset(PlaygroundRouterTestState::$filters['document_title_parts']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$filters['get_canonical_url']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$actions['wp_head']))->toBeTrue();
});

test('sitemap отдаёт RU и EN URL опубликованных страниц и исключает черновики, приватные, trash и дубли', function () {
    PlaygroundRouterTestState::$options = ['permalink_structure' => '/%postname%/'];
    PlaygroundRouterTestState::$pages = [
        (object) ['ID' => 5, 'post_type' => 'page', 'post_status' => 'publish', 'post_modified_gmt' => '2026-01-02 03:04:05'],
        (object) ['ID' => 16, 'post_type' => 'page', 'post_status' => 'publish', 'post_modified_gmt' => '2026-01-02 03:04:05'],
        (object) ['ID' => 17, 'post_type' => 'page', 'post_status' => 'publish', 'post_modified_gmt' => ''],
        (object) ['ID' => 18, 'post_type' => 'page', 'post_status' => 'draft', 'post_modified_gmt' => '2026-01-03 00:00:00'],
        (object) ['ID' => 19, 'post_type' => 'page', 'post_status' => 'private', 'post_modified_gmt' => '2026-01-03 00:00:00'],
        (object) ['ID' => 20, 'post_type' => 'page', 'post_status' => 'trash', 'post_modified_gmt' => '2026-01-03 00:00:00'],
        (object) ['ID' => 21, 'post_type' => 'page', 'post_status' => 'publish', 'post_modified_gmt' => '2026-01-03 00:00:00'],
    ];
    PlaygroundRouterTestState::$pageUris = [
        5 => 'playground',
        16 => 'components',
        17 => 'components/button',
        18 => 'components/draft',
        19 => 'components/private',
        20 => 'components/trash',
        21 => 'components/button',
    ];

    $entries = sitemapForTest()->pageEntries();
    $locs = array_column($entries, 'loc');

    expect($locs)->toBe([
        'https://example.test/ru/',
        'https://example.test/en/',
        'https://example.test/ru/components/',
        'https://example.test/en/components/',
        'https://example.test/ru/components/button/',
        'https://example.test/en/components/button/',
    ])->and($entries[0]['lastmod'] ?? null)->toBe('2026-01-02T03:04:05+00:00')
        ->and(array_key_exists('lastmod', $entries[4]))->toBeFalse();
});

test('sitemap содержит 166 уникальных URL и совпадает с canonical из SEO-конфига', function () {
    PlaygroundRouterTestState::$options = ['permalink_structure' => '/%postname%/'];

    $config = require dirname(__DIR__, 2) . '/web/app/themes/sage/config/seo.php';
    $keys = array_keys($config['pages']);
    $id = 1;

    foreach ($keys as $key) {
        PlaygroundRouterTestState::$pages[] = (object) [
            'ID' => $id,
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_modified_gmt' => '2026-01-02 03:04:05',
        ];
        PlaygroundRouterTestState::$pageUris[$id] = $key;
        $id++;
    }

    $seo = seoMetadataForTest();
    $sitemap = sitemapForTest();
    $locs = array_column($sitemap->pageEntries(), 'loc');
    $expected = [];

    foreach ($keys as $key) {
        foreach (['ru', 'en'] as $language) {
            $expected[] = $seo->canonicalUrlFor($key, $language, 'https://example.test/', '/%postname%/');
        }
    }

    expect($locs)->toHaveCount(166)
        ->and(array_values(array_unique($locs)))->toHaveCount(166)
        ->and($locs)->toEqualCanonicalizing($expected)
        ->and($locs)->toContain('https://example.test/ru/')
        ->and($locs)->toContain('https://example.test/en/')
        ->and($locs)->toContain('https://example.test/ru/components/')
        ->and($locs)->toContain('https://example.test/en/components/')
        ->and($locs)->toContain('https://example.test/ru/components/button/')
        ->and($locs)->toContain('https://example.test/en/components/button/')
        ->and($locs)->toContain('https://example.test/ru/docs/introduction/')
        ->and($locs)->toContain('https://example.test/en/docs/introduction/');
});

test('sitemap оставляет только страницы и подключает свои фильтры', function () {
    PlaygroundRouterTestState::$options = ['permalink_structure' => '/%postname%/'];
    PlaygroundRouterTestState::$pages = [
        (object) ['ID' => 16, 'post_type' => 'page', 'post_status' => 'publish', 'post_modified_gmt' => '2026-01-02 03:04:05'],
    ];
    PlaygroundRouterTestState::$pageUris = [16 => 'components'];
    $_SERVER['REQUEST_URI'] = '/ru/';

    $sitemap = sitemapForTest();
    $provider = new stdClass();
    $page = new stdClass();

    expect($sitemap->filterSitemapsEnabled(false))->toBeTrue()
        ->and($sitemap->filterProvider($provider, 'posts'))->toBe($provider)
        ->and($sitemap->filterProvider($provider, 'taxonomies'))->toBeNull()
        ->and($sitemap->filterProvider($provider, 'users'))->toBeNull()
        ->and($sitemap->filterPostTypes(['post' => $page, 'page' => $page, 'attachment' => $page]))
        ->toBe(['page' => $page])
        ->and($sitemap->filterPageUrlList(null, 'post', 1))->toBeNull()
        ->and($sitemap->filterPageUrlList(null, 'page', 1))->toHaveCount(2)
        ->and($sitemap->filterPageUrlList(null, 'page', 2))->toBe([])
        ->and($sitemap->filterMaxNumPages(null, 'page'))->toBe(1)
        ->and(isset(PlaygroundRouterTestState::$filters['wp_sitemaps_enabled']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$filters['wp_sitemaps_add_provider']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$filters['wp_sitemaps_post_types']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$filters['wp_sitemaps_posts_pre_max_num_pages']))->toBeTrue()
        ->and(isset(PlaygroundRouterTestState::$filters['wp_sitemaps_posts_pre_url_list']))->toBeTrue();
});
