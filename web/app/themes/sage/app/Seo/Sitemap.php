<?php

namespace App\Seo;

use App\I18n\LanguageManager;

/**
 * XML Sitemap Playground на базе штатного WordPress Sitemaps API.
 *
 * Провайдер posts ограничивается типом page. Для каждой опубликованной
 * страницы создаются RU- и EN-URL через canonical из SeoMetadata.
 */
final class Sitemap
{
    private bool $booted = false;

    public function __construct(
        private readonly LanguageManager $languages,
        private readonly SeoMetadata $seo,
    ) {}

    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        $this->booted = true;

        add_filter('wp_sitemaps_enabled', [$this, 'filterSitemapsEnabled']);
        add_filter('wp_sitemaps_add_provider', [$this, 'filterProvider'], 10, 2);
        add_filter('wp_sitemaps_post_types', [$this, 'filterPostTypes']);
        add_filter('wp_sitemaps_posts_pre_max_num_pages', [$this, 'filterMaxNumPages'], 10, 2);
        add_filter('wp_sitemaps_posts_pre_url_list', [$this, 'filterPageUrlList'], 10, 3);
    }

    /**
     * В development Bedrock DISALLOW_INDEXING выставляет blog_public=0,
     * поэтому core отключает sitemap. Оставляем sitemap доступным для проверки;
     * meta robots и robots.txt при этом не меняются.
     *
     * @param  mixed  $enabled
     */
    public function filterSitemapsEnabled($enabled): bool
    {
        return true;
    }

    /**
     * Оставить только провайдер posts: его подтипы ниже ограничиваются page.
     *
     * @param  mixed  $provider
     * @param  mixed  $name
     * @return mixed
     */
    public function filterProvider($provider, $name)
    {
        if ($name !== 'posts') {
            return null;
        }

        return $provider;
    }

    /**
     * @param  mixed  $postTypes
     * @return array<string, mixed>
     */
    public function filterPostTypes($postTypes): array
    {
        if (! is_array($postTypes) || ! isset($postTypes['page'])) {
            return [];
        }

        return ['page' => $postTypes['page']];
    }

    /**
     * @param  mixed  $maxNumPages
     * @param  mixed  $postType
     */
    public function filterMaxNumPages($maxNumPages, $postType): int
    {
        if ($postType !== 'page') {
            return (int) $maxNumPages;
        }

        return (int) ceil(count($this->pageEntries()) / $this->maxUrls());
    }

    /**
     * @param  mixed  $urlList
     * @param  mixed  $postType
     * @param  mixed  $pageNumber
     * @return mixed
     */
    public function filterPageUrlList($urlList, $postType, $pageNumber)
    {
        if ($postType !== 'page') {
            return $urlList;
        }

        $maxUrls = $this->maxUrls();
        $pageNumber = max(1, (int) $pageNumber);

        return array_slice($this->pageEntries(), ($pageNumber - 1) * $maxUrls, $maxUrls);
    }

    /**
     * @return array<int, array{loc: string, lastmod?: string}>
     */
    public function pageEntries(): array
    {
        $pages = get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'ID',
            'order' => 'ASC',
            'no_found_rows' => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);

        if (! is_array($pages)) {
            return [];
        }

        $entries = [];
        $seen = [];

        foreach ($pages as $page) {
            if (! is_object($page) || ($page->post_type ?? '') !== 'page' || ($page->post_status ?? '') !== 'publish') {
                continue;
            }

            $pageKey = get_page_uri($page);

            if (! is_string($pageKey) || trim($pageKey) === '') {
                continue;
            }

            $pageKey = trim($pageKey, '/');
            $lastmod = $this->lastmodFor($page);

            foreach ($this->languages->all() as $code => $language) {
                $url = $this->seo->canonicalUrlFor($pageKey, $code);

                if (isset($seen[$url])) {
                    continue;
                }

                $entry = ['loc' => $url];

                if ($lastmod !== null) {
                    $entry['lastmod'] = $lastmod;
                }

                $entries[] = $entry;
                $seen[$url] = true;
            }
        }

        return $entries;
    }

    private function maxUrls(): int
    {
        $maxUrls = function_exists('wp_sitemaps_get_max_urls')
            ? (int) wp_sitemaps_get_max_urls('post')
            : 2000;

        return max(1, $maxUrls);
    }

    /**
     * @param  mixed  $page
     */
    private function lastmodFor($page): ?string
    {
        $modified = is_object($page) && isset($page->post_modified_gmt) && is_string($page->post_modified_gmt)
            ? trim($page->post_modified_gmt)
            : '';

        if ($modified === '' || str_starts_with($modified, '0000-00-00')) {
            return null;
        }

        $timestamp = strtotime($modified . ' UTC');

        if ($timestamp === false || $timestamp <= 0) {
            return null;
        }

        return gmdate('c', $timestamp);
    }
}
