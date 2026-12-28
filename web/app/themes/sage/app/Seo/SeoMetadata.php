<?php

namespace App\Seo;

use App\I18n\LanguageManager;
use App\Routing\PlaygroundRouter;

/**
 * SEO-метаданные страниц Playground для языковых версий RU / EN.
 *
 * Централизованные значения лежат в config/seo.php.
 */
final class SeoMetadata
{
    private bool $booted = false;

    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(
        private readonly LanguageManager $languages,
        private readonly PlaygroundRouter $router,
        private readonly array $config,
    ) {}

    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        $this->booted = true;

        add_filter('document_title_parts', [$this, 'filterDocumentTitleParts']);
        add_filter('get_canonical_url', [$this, 'filterCanonicalUrl'], 10, 2);
        add_action('wp_head', [$this, 'renderHead'], 1);
    }

    /**
     * @param  array<string, mixed>  $parts
     * @return array<string, mixed>
     */
    public function filterDocumentTitleParts(array $parts): array
    {
        if (! $this->isSeoEnabled() || ! is_singular('page')) {
            return $parts;
        }

        $pageKey = $this->currentPageKey();

        if ($pageKey === null) {
            return $parts;
        }

        $metadata = $this->metadataFor($pageKey, $this->router->currentLanguageCode());

        if ($metadata === null) {
            return $parts;
        }

        return ['title' => $metadata['title']];
    }

    /**
     * @param  mixed  $canonicalUrl
     * @param  mixed  $post
     * @return mixed
     */
    public function filterCanonicalUrl($canonicalUrl, $post)
    {
        if (! $this->isSeoEnabled() || ! is_object($post) || ! isset($post->ID)) {
            return $canonicalUrl;
        }

        if (($post->post_type ?? '') !== 'page') {
            return $canonicalUrl;
        }

        $pageKey = $this->pageKeyForPost($post);

        if ($pageKey === null) {
            return $canonicalUrl;
        }

        return $this->canonicalUrlFor($pageKey, $this->router->currentLanguageCode());
    }

    public function renderHead(): void
    {
        if (! $this->isSeoEnabled() || ! is_singular('page')) {
            return;
        }

        $pageKey = $this->currentPageKey();

        if ($pageKey === null) {
            return;
        }

        $languageCode = $this->router->currentLanguageCode();
        $metadata = $this->metadataFor($pageKey, $languageCode);

        if ($metadata === null) {
            return;
        }

        $canonical = $this->canonicalUrlFor($pageKey, $languageCode);
        $hreflangs = $this->hreflangLinksFor($pageKey);
        $currentLanguage = $this->router->currentLanguage();

        echo '<meta name="description" content="' . esc_attr($metadata['description']) . '" />' . "\n";

        foreach ($hreflangs as $hreflang => $url) {
            echo '<link rel="alternate" hreflang="' . esc_attr($hreflang) . '" href="' . esc_url($url) . '" />' . "\n";
        }

        echo '<meta property="og:title" content="' . esc_attr($metadata['title']) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($metadata['description']) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($canonical) . '" />' . "\n";
        echo '<meta property="og:locale" content="' . esc_attr($currentLanguage->ogLocale) . '" />' . "\n";

        foreach ($this->languages->all() as $code => $language) {
            if ($code === $currentLanguage->code) {
                continue;
            }

            echo '<meta property="og:locale:alternate" content="' . esc_attr($language->ogLocale) . '" />' . "\n";
        }
    }

    /**
     * @return array{title: string, description: string}|null
     */
    public function metadataFor(string $pageKey, string $languageCode): ?array
    {
        $pages = $this->config['pages'] ?? [];
        $entry = is_array($pages) ? ($pages[trim($pageKey, '/')][$languageCode] ?? null) : null;

        if (! is_array($entry)) {
            return null;
        }

        $title = is_string($entry['title'] ?? null) ? trim($entry['title']) : '';
        $description = is_string($entry['description'] ?? null) ? trim($entry['description']) : '';

        if ($title === '' || $description === '') {
            return null;
        }

        return [
            'title' => $title,
            'description' => $description,
        ];
    }

    public function canonicalUrlFor(
        string $pageKey,
        string $languageCode,
        ?string $baseUrl = null,
        ?string $permalinkStructure = null,
    ): string {
        $base = $baseUrl ?? home_url('/');
        $url = $this->languages->url($this->pathForPageKey($pageKey), $languageCode, $base);
        $structure = $permalinkStructure ?? (string) get_option('permalink_structure');
        $hasTrailingSlash = $structure === '' || str_ends_with($structure, '/');

        return $hasTrailingSlash ? rtrim($url, '/') . '/' : rtrim($url, '/');
    }

    /**
     * @return array<string, string>
     */
    public function hreflangLinksFor(string $pageKey, ?string $baseUrl = null): array
    {
        return $this->languages->alternates(
            $this->pathForPageKey($pageKey),
            $baseUrl ?? home_url('/'),
        );
    }

    private function currentPageKey(): ?string
    {
        if (! is_singular('page')) {
            return null;
        }

        return $this->pageKeyForPost(get_queried_object());
    }

    /**
     * @param  mixed  $post
     */
    private function pageKeyForPost($post): ?string
    {
        if (! is_object($post) || ($post->post_type ?? '') !== 'page') {
            return null;
        }

        $uri = get_page_uri($post);

        if (! is_string($uri) || $uri === '') {
            return null;
        }

        return trim($uri, '/');
    }

    private function pathForPageKey(string $pageKey): string
    {
        $key = trim($pageKey, '/');

        if ($key === '' || $key === 'playground') {
            return '/';
        }

        return '/' . $key . '/';
    }

    private function isSeoEnabled(): bool
    {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return false;
        }

        if (defined('WP_CLI') && WP_CLI) {
            return false;
        }

        if (defined('REST_REQUEST') && REST_REQUEST) {
            return false;
        }

        if (function_exists('wp_is_serving_rest_request') && wp_is_serving_rest_request()) {
            return false;
        }

        return ! is_404();
    }
}
