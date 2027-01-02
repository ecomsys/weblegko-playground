<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Подключить переводы темы из каталога languages.
 *
 * WordPress загружает файл текущей локали при первом обращении к text domain.
 */
add_action('rest_api_init', function () {
    register_rest_route('weblegko/v1', '/icons', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function (\WP_REST_Request $request) {
            $iconDir = base_path('vendor/mallardduck/blade-lucide-icons/resources/svg/icons');
            $allIcons = [];

            if (is_dir($iconDir)) {
                $allIcons = collect(glob($iconDir . '/*.svg'))
                    ->map(fn($file) => pathinfo($file, PATHINFO_FILENAME))
                    ->sort()
                    ->values()
                    ->all();
            }

            $query = trim(sanitize_text_field((string) $request->get_param('q')));

            if ($query === '') {
                $matches = $allIcons;
            } else {
                $matches = \App\Support\IconSearch::rank($allIcons, $query);
            }

            $limit = (int) $request->get_param('limit');
            if ($limit < 1 || $limit > 96) {
                $limit = 96;
            }

            $shown = array_slice($matches, 0, $limit);
            $suggestions = array_slice($matches, 0, 10);

            $html = '';
            if (function_exists('view')) {
                $html = view('playground.partials.icon-results', [
                    'shown' => $shown,
                    'matches' => $matches,
                    'allIcons' => $allIcons,
                    'query' => $query,
                ])->render();
            }

            return new \WP_REST_Response([
                'suggestions' => $suggestions,
                'html' => $html,
                'count' => count($matches),
                'total' => count($allIcons),
                'shown' => count($shown),
            ], 200);
        },
        'args' => [
            'q' => [
                'sanitize_callback' => 'sanitize_text_field',
                'default' => '',
            ],
            'limit' => [
                'sanitize_callback' => 'absint',
                'default' => 96,
            ],
        ],
    ]);
});

add_action('after_setup_theme', function () {
    load_theme_textdomain('sage', get_template_directory() . '/languages');
}, 5);

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Enqueue the block editor script dependencies.
 *
 * @return void
 */
add_action('enqueue_block_editor_assets', function () {
    if (Vite::isRunningHot()) {
        return;
    }

    $dependencies = json_decode(Vite::content('editor.deps.json'));

    foreach ($dependencies as $dependency) {
        if (! wp_script_is($dependency)) {
            wp_enqueue_script($dependency);
        }
    }
});

/**
 * Inject scripts into the block editor.
 *
 * Printed after core's import map (priority 9), as Firefox
 * ignores an import map that follows a module script or preload.
 *
 * @return void
 */
add_action('admin_print_footer_scripts', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Disable on-demand block asset loading.
 *
 * @link https://core.trac.wordpress.org/ticket/61965
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});
