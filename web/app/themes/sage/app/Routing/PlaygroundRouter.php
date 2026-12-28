<?php

namespace App\Routing;

use App\I18n\Language;
use App\I18n\LanguageManager;

/**
 * Языковая маршрутизация Playground: /ru/... и /en/... поверх единых WordPress Pages.
 *
 * Правила rewrite добавляются в runtime через фильтр option_rewrite_rules,
 * поэтому база данных и сохранённые rewrite rules не изменяются.
 */
final class PlaygroundRouter
{
    public const QUERY_VAR = 'playground_lang';

    private Language $currentLanguage;

    private bool $booted = false;

    public function __construct(
        private readonly LanguageManager $languages,
    ) {
        $this->currentLanguage = $this->languages->default();
    }

    /**
     * Подключить хуки WordPress и определить язык запроса как можно раньше.
     */
    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        $this->booted = true;
        $this->currentLanguage = $this->detectRequestLanguage();

        add_filter('query_vars', [$this, 'registerQueryVar']);
        add_filter('option_rewrite_rules', [$this, 'filterRewriteRules']);
        add_filter('request', [$this, 'filterRequest']);
        add_filter('determine_locale', [$this, 'filterDetermineLocale']);
        add_filter('locale', [$this, 'filterLocale']);
        add_filter('page_link', [$this, 'filterPageLink'], 10, 3);
        add_filter('redirect_canonical', [$this, 'filterRedirectCanonical'], 10, 2);
        add_action('template_redirect', [$this, 'redirectLegacyUrl'], 1);
    }

    public function currentLanguage(): Language
    {
        return $this->currentLanguage;
    }

    public function currentLanguageCode(): string
    {
        return $this->currentLanguage->code;
    }

    /**
     * Зарегистрировать query var языка.
     *
     * @param  array<int, string>  $queryVars
     * @return array<int, string>
     */
    public function registerQueryVar(array $queryVars): array
    {
        if (! in_array(self::QUERY_VAR, $queryVars, true)) {
            $queryVars[] = self::QUERY_VAR;
        }

        return $queryVars;
    }

    /**
     * Добавить префиксные правила для /ru/... и /en/... без записи в БД.
     *
     * @param  mixed  $rules
     * @return mixed
     */
    public function filterRewriteRules($rules)
    {
        if (! is_array($rules) || $rules === []) {
            return $rules;
        }

        $localizedRules = [];

        foreach ($this->languages->all() as $code => $language) {
            $localizedRules['^' . preg_quote($code, '#') . '/?$'] = $this->homeQuery($code);

            foreach ($rules as $match => $query) {
                if (! is_string($match) || ! is_string($query) || $this->shouldSkipRule($match, $query)) {
                    continue;
                }

                $prefixedMatch = '^' . preg_quote($code, '#') . '/' . ltrim($match, '^');
                $localizedRules[$prefixedMatch] = $this->localizeQuery($query, $code);
            }
        }

        return $localizedRules + $rules;
    }

    /**
     * Зафиксировать язык по пути запроса и не доверять GET-параметру.
     *
     * @param  array<string, mixed>  $queryVars
     * @return array<string, mixed>
     */
    public function filterRequest(array $queryVars): array
    {
        if ($this->isRoutingExcluded()) {
            return $queryVars;
        }

        $path = $this->requestPath();
        $language = $this->languageFromPath($path);

        if ($language !== null) {
            $this->currentLanguage = $language;
            $queryVars[self::QUERY_VAR] = $language->code;

            return $this->prepareLanguageHomeQuery($path, $language, $queryVars);
        }

        $this->currentLanguage = $this->languages->default();
        unset($queryVars[self::QUERY_VAR]);

        if ($this->looksLikeUnsupportedLanguagePrefix($path)) {
            return ['error' => '404'];
        }

        return $queryVars;
    }

    /**
     * Переключить locale WordPress по языку URL на фронтенде.
     *
     * @param  mixed  $locale
     * @return mixed
     */
    public function filterDetermineLocale($locale)
    {
        if (! is_string($locale) || $locale === '' || $this->isLocaleSwitchingExcluded()) {
            return $locale;
        }

        return $this->languages->locale($this->currentLanguage);
    }

    /**
     * Переключить locale WordPress по языку URL для get_locale().
     *
     * @param  mixed  $locale
     * @return mixed
     */
    public function filterLocale($locale)
    {
        return $this->filterDetermineLocale($locale);
    }

    /**
     * Построить ссылки переключателя языка для текущего URL.
     *
     * @return array<string, array{code: string, short: string, label: string, url: string, active: bool}>
     */
    public function languageSwitcherLinks(?string $currentUrl = null): array
    {
        $currentUrl ??= $this->currentRequestUrl();
        $activeCode = $this->languages->detect($currentUrl)->code;
        $links = [];

        foreach ($this->languages->all() as $code => $language) {
            $links[$code] = [
                'code' => $code,
                'short' => $language->short,
                'label' => $language->label,
                'url' => $this->languageSwitcherUrl($code, $currentUrl),
                'active' => $code === $activeCode,
            ];
        }

        return $links;
    }

    /**
     * Построить URL переключения на указанный язык.
     */
    public function languageSwitcherUrl(string $languageCode, ?string $currentUrl = null): string
    {
        $target = $this->languages->get($languageCode);
        $currentUrl ??= $this->currentRequestUrl();
        $cleanUrl = $this->withoutLanguagePrefixes($currentUrl);
        $candidate = $this->languages->switchUrl($cleanUrl, $target);

        if ($this->isSwitcherTargetAvailable($candidate)) {
            return $candidate;
        }

        return $this->languages->url(
            '/',
            $target,
            $this->isAbsoluteUrl($currentUrl) ? home_url('/') : null,
        );
    }

    /**
     * Локализовать permalink WordPress Page для текущего языка запроса.
     *
     * @param  mixed  $link
     * @param  mixed  $postId
     * @param  mixed  $sample
     * @return mixed
     */
    public function filterPageLink($link, $postId = 0, $sample = false)
    {
        if (! is_string($link) || $link === '' || $this->isRoutingExcluded()) {
            return $link;
        }

        return $this->languages->switchUrl($link, $this->currentLanguage);
    }

    /**
     * Перенаправить старый URL без языкового префикса на язык по умолчанию.
     *
     * Только GET/HEAD, только существующие front-end URL, с сохранением query string.
     */
    public function redirectLegacyUrl(): void
    {
        if ($this->isRoutingExcluded() || is_404()) {
            return;
        }

        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

        if (! in_array($method, ['GET', 'HEAD'], true)) {
            return;
        }

        $path = $this->requestPath();

        if ($this->languageFromPath($path) !== null) {
            return;
        }

        if ($this->isExcludedLegacyPath($path)) {
            return;
        }

        if (
            isset($_GET['rest_route'])
            || isset($_GET['sitemap'])
            || isset($_GET['robots'])
            || isset($_GET['favicon'])
        ) {
            return;
        }

        $targetPath = $path;

        if ($targetPath !== '/' && ! str_ends_with($targetPath, '/') && (is_page() || is_front_page())) {
            $targetPath .= '/';
        }

        $target = $this->languages->url(
            $targetPath,
            $this->languages->defaultCode(),
            home_url('/'),
        );

        $queryString = (string) ($_SERVER['QUERY_STRING'] ?? '');

        if ($queryString !== '') {
            $target .= '?' . $queryString;
        }

        wp_safe_redirect($target, 301, 'Playground language router');
        exit;
    }

    /**
     * Не допустить удаления языкового префикса и переходов между /ru/ и /en/
     * в redirect_canonical.
     *
     * @param  mixed  $redirectUrl
     * @param  mixed  $requestedUrl
     * @return mixed
     */
    public function filterRedirectCanonical($redirectUrl, $requestedUrl)
    {
        if (! is_string($redirectUrl) || $redirectUrl === '' || ! is_string($requestedUrl) || $requestedUrl === '') {
            return $redirectUrl;
        }

        if ($this->isRoutingExcluded()) {
            return $redirectUrl;
        }

        $requestedPath = $this->pathFromUrl($requestedUrl);

        if ($this->looksLikeUnsupportedLanguagePrefix($requestedPath)) {
            return false;
        }

        $language = $this->languageFromPath($requestedPath);

        if ($language === null || ! $this->isLocalUrl($redirectUrl)) {
            return $redirectUrl;
        }

        $localizedUrl = $this->languages->switchUrl($redirectUrl, $language);
        $localizedPath = $this->pathFromUrl($localizedUrl);

        if (
            $this->isLanguageHomePath($requestedPath, $language->code)
            && $this->isLanguageHomePath($localizedPath, $language->code)
            && $this->sameUrlIgnoringScheme($requestedUrl, $localizedUrl)
        ) {
            return false;
        }

        return $localizedUrl;
    }

    private function detectRequestLanguage(): Language
    {
        if ($this->isRoutingExcluded()) {
            return $this->languages->default();
        }

        return $this->languageFromPath($this->requestPath()) ?? $this->languages->default();
    }

    private function languageFromPath(string $path): ?Language
    {
        $segments = explode('/', ltrim($path, '/'));
        $first = $segments[0] ?? '';

        if ($first === '' || ! $this->languages->isSupported($first)) {
            return null;
        }

        return $this->languages->get($first);
    }

    private function homeQuery(string $code): string
    {
        return 'index.php?' . self::QUERY_VAR . '=' . rawurlencode($code);
    }

    /**
     * Для языка на главной восстановить page_id статической главной,
     * как это делает WP_Query без дополнительного query var.
     *
     * @param  array<string, mixed>  $queryVars
     * @return array<string, mixed>
     */
    private function prepareLanguageHomeQuery(string $path, Language $language, array $queryVars): array
    {
        if (! $this->isLanguageHomeRequestPath($path, $language->code)) {
            return $queryVars;
        }

        if (get_option('show_on_front') !== 'page') {
            return $queryVars;
        }

        $frontPageId = (int) get_option('page_on_front');

        if ($frontPageId <= 0) {
            return $queryVars;
        }

        $allowedKeys = [self::QUERY_VAR, 'preview', 'page', 'paged', 'cpage'];

        if (array_diff(array_keys($queryVars), $allowedKeys) !== []) {
            return $queryVars;
        }

        $queryVars['page_id'] = $frontPageId;

        if (! empty($queryVars['paged'])) {
            $queryVars['page'] = $queryVars['paged'];
            unset($queryVars['paged']);
        }

        return $queryVars;
    }

    private function isLanguageHomeRequestPath(string $path, string $code): bool
    {
        $trimmed = '/' . trim($path, '/');

        if ($trimmed === '/' . $code) {
            return true;
        }

        return preg_match('~^/' . preg_quote($code, '~') . '/page/[0-9]+$~', $trimmed) === 1;
    }

    private function localizeQuery(string $query, string $code): string
    {
        if ($query === 'index.php') {
            return 'index.php?' . self::QUERY_VAR . '=' . rawurlencode($code);
        }

        if (str_starts_with($query, 'index.php?')) {
            $suffix = ltrim(substr($query, strlen('index.php?')), '&');

            return 'index.php?' . self::QUERY_VAR . '=' . rawurlencode($code)
                . ($suffix !== '' ? '&' . $suffix : '');
        }

        return $query;
    }

    private function shouldSkipRule(string $match, string $query): bool
    {
        if ($match === '' || $match === '^$' || $match === '$') {
            return true;
        }

        foreach ([
            'rest_route=',
            'sitemap=',
            'robots=',
            'favicon=',
            'error=403',
            'register=true',
            'signup=true',
            'activate=true',
            'random=',
        ] as $needle) {
            if (str_contains($query, $needle)) {
                return true;
            }
        }

        foreach ([
            'robots\\.txt',
            'favicon\\.ico',
            'sitemap\\.xml',
            'wp-sitemap',
            '.*wp-',
            '^wp-json',
            '^wp-',
            '^index\\.php/wp-json',
            '^index\\.php/',
        ] as $needle) {
            if (str_contains($match, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function requestPath(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');

        return $this->normalizePath($this->pathFromUrl($uri));
    }

    private function pathFromUrl(string $url): string
    {
        $path = wp_parse_url($url, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return '/';
        }

        $homePath = wp_parse_url(home_url('/'), PHP_URL_PATH);

        if (is_string($homePath) && $homePath !== '' && $homePath !== '/') {
            $homePath = '/' . trim($homePath, '/');

            if ($path === $homePath) {
                $path = '/';
            } elseif (str_starts_with($path, $homePath . '/')) {
                $path = substr($path, strlen($homePath));
            }
        }

        return $this->normalizePath($path);
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        $path = preg_replace('~/{2,}~', '/', $path) ?? $path;

        return $path === '' ? '/' : $path;
    }

    private function isRoutingExcluded(): bool
    {
        if (is_admin()) {
            return true;
        }

        if (function_exists('wp_doing_ajax') && wp_doing_ajax()) {
            return true;
        }

        if (function_exists('wp_doing_cron') && wp_doing_cron()) {
            return true;
        }

        if (defined('WP_CLI') && WP_CLI) {
            return true;
        }

        if (isset($_GET['rest_route'])) {
            return true;
        }

        if (defined('REST_REQUEST') && REST_REQUEST) {
            return true;
        }

        if (function_exists('wp_is_serving_rest_request') && wp_is_serving_rest_request()) {
            return true;
        }

        return false;
    }

    private function currentRequestUrl(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');

        if ($this->isAbsoluteUrl($uri)) {
            return $uri;
        }

        return rtrim(home_url('/'), '/') . '/' . ltrim($uri, '/');
    }

    private function withoutLanguagePrefixes(string $url): string
    {
        $clean = $url;

        for ($i = 0; $i < 10; $i++) {
            $stripped = $this->languages->stripPrefix($clean);

            if ($stripped === $clean) {
                break;
            }

            $clean = $stripped;
        }

        return $clean;
    }

    private function isSwitcherTargetAvailable(string $url): bool
    {
        $path = $this->languages->stripPrefix($this->pathFromUrl($url));

        if ($path === '/') {
            return true;
        }

        if (! function_exists('url_to_postid')) {
            return true;
        }

        return url_to_postid(home_url($path)) > 0;
    }

    private function isAbsoluteUrl(string $url): bool
    {
        return preg_match('~^[a-z][a-z0-9+.-]*://~i', $url) === 1;
    }

    private function isLocaleSwitchingExcluded(): bool
    {
        if ($this->isRoutingExcluded()) {
            return true;
        }

        return $this->isServicePath($this->requestPath());
    }

    private function isServicePath(string $path): bool
    {
        $lower = strtolower('/' . ltrim($path, '/'));

        foreach ([
            '/wp-admin',
            '/wp-json',
            '/wp-login.php',
            '/wp-content/',
            '/wp-includes/',
            '/wp-cron.php',
            '/xmlrpc.php',
            '/wp-activate.php',
            '/wp-signup.php',
            '/wp-trackback.php',
            '/wp-comments-post.php',
            '/index.php',
            '/.well-known/',
            '/robots.txt',
            '/favicon.ico',
            '/sitemap.xml',
            '/wp-sitemap',
        ] as $prefix) {
            if ($lower === rtrim($prefix, '/') || str_starts_with($lower, $prefix)) {
                return true;
            }
        }

        if (str_ends_with($lower, '.php')) {
            return true;
        }

        return str_contains(basename($lower), '.');
    }

    private function isExcludedLegacyPath(string $path): bool
    {
        return $this->isServicePath($path) || $this->looksLikeUnsupportedLanguagePrefix($path);
    }

    private function looksLikeUnsupportedLanguagePrefix(string $path): bool
    {
        if ($this->isServicePath($path)) {
            return false;
        }

        $segments = explode('/', ltrim($path, '/'));
        $first = $segments[0] ?? '';

        if ($first === '' || $this->languages->isSupported($first)) {
            return false;
        }

        return preg_match('/^[a-z]{2,3}(?:-[a-z0-9]+)*$/i', $first) === 1;
    }

    private function isLocalUrl(string $url): bool
    {
        $host = wp_parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return true;
        }

        $homeHost = wp_parse_url(home_url('/'), PHP_URL_HOST);

        return is_string($homeHost) && strtolower($host) === strtolower($homeHost);
    }

    private function isLanguageHomePath(string $path, string $code): bool
    {
        return $path === '/' . $code . '/' || $path === '/' . $code;
    }

    private function sameUrlIgnoringScheme(string $left, string $right): bool
    {
        $leftParts = wp_parse_url($left);
        $rightParts = wp_parse_url($right);

        if (! is_array($leftParts) || ! is_array($rightParts)) {
            return false;
        }

        $keys = ['host', 'port', 'path', 'query'];

        foreach ($keys as $key) {
            $leftValue = $leftParts[$key] ?? '';
            $rightValue = $rightParts[$key] ?? '';

            if ($key === 'path') {
                $leftValue = $leftValue === '' ? '/' : $leftValue;
                $rightValue = $rightValue === '' ? '/' : $rightValue;
            }

            if ($key === 'host') {
                $leftValue = strtolower((string) $leftValue);
                $rightValue = strtolower((string) $rightValue);
            }

            if ((string) $leftValue !== (string) $rightValue) {
                return false;
            }
        }

        return true;
    }
}
