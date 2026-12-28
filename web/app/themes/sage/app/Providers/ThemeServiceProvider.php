<?php

namespace App\Providers;

use App\Content\ContentRepository;
use App\I18n\LanguageManager;
use App\Routing\PlaygroundRouter;
use App\Seo\SeoMetadata;
use App\Seo\Sitemap;
use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        parent::register();

        $this->app->singleton(LanguageManager::class, function ($app) {
            return new LanguageManager((array) $app['config']->get('languages', []));
        });

        $this->app->singleton(PlaygroundRouter::class, function ($app) {
            return new PlaygroundRouter($app->make(LanguageManager::class));
        });

        $this->app->singleton(ContentRepository::class, function ($app) {
            return new ContentRepository(
                $app->make(LanguageManager::class),
                $app->make(PlaygroundRouter::class),
                dirname(__DIR__, 2) . '/resources/content',
            );
        });

        $this->app->singleton(SeoMetadata::class, function ($app) {
            return new SeoMetadata(
                $app->make(LanguageManager::class),
                $app->make(PlaygroundRouter::class),
                (array) $app['config']->get('seo', []),
            );
        });

        $this->app->singleton(Sitemap::class, function ($app) {
            return new Sitemap(
                $app->make(LanguageManager::class),
                $app->make(SeoMetadata::class),
            );
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        $this->app->make(PlaygroundRouter::class)->boot();
        $this->app->make(SeoMetadata::class)->boot();
        $this->app->make(Sitemap::class)->boot();
    }
}
