<?php
  $playgroundContent = app(\App\Content\ContentRepository::class);
  $playgroundNavigation = $playgroundContent->navigation();
  $playgroundGroups = require get_theme_file_path('resources/views/playground/manifest.php');
  $playgroundPost = get_post();
  $playgroundSlug = $playgroundPost ? $playgroundPost->post_name : '';
  $playgroundParent = $playgroundPost && $playgroundPost->post_parent ? get_post_field('post_name', $playgroundPost->post_parent) : '';
?>
<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
      (function () {
        /* === Настройки масштабирования (одно место) === */
        var CONFIG = {
          ENABLE_VIEWPORT_SCALE: true,
          BREAKPOINT: 1440,
          DESIGN_WIDTH: 1440,
          BASE_FONT: 16
        };
        if (!CONFIG.ENABLE_VIEWPORT_SCALE) return;

        var BREAKPOINT = CONFIG.BREAKPOINT;
        var DESIGN_WIDTH = CONFIG.DESIGN_WIDTH;
        var BASE_FONT = CONFIG.BASE_FONT;

        var meta = document.querySelector('meta[name="viewport"]');
        var html = document.documentElement;

        function applyViewportAndRem() {
          var screenWidth = window.screen.width;
          var dpr = window.devicePixelRatio || 1;
          var realWidth = screenWidth / dpr;

          var scale;
          if (realWidth < BREAKPOINT) {
            if (meta) meta.setAttribute('content', 'width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no');
            scale = 1;
          } else {
            scale = realWidth / DESIGN_WIDTH;
            if (meta) meta.setAttribute('content', 'width=' + DESIGN_WIDTH + ', initial-scale=' + scale + ', maximum-scale=' + scale + ', user-scalable=no');
          }

          window.__viewportScale = scale;

          var w = window.innerWidth;
          if (w >= BREAKPOINT) {
            html.style.fontSize = (BASE_FONT * (w / BREAKPOINT)) + 'px';
          } else {
            html.style.fontSize = BASE_FONT + 'px';
          }
        }

        applyViewportAndRem();

        var rAF;
        window.addEventListener('resize', function () {
          if (rAF) return;
          rAF = requestAnimationFrame(function () {
            rAF = null;
            applyViewportAndRem();
            window.dispatchEvent(new CustomEvent('viewport-scale-changed'));
          });
        }, { passive: true });
      })();
    </script>
    @php(do_action('get_header'))
    @php(wp_head())
    <script>if (localStorage.getItem('playground-theme') === 'dark') document.documentElement.classList.add('dark');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body style="display: block" @php(body_class('min-h-screen bg-background text-foreground antialiased'))>
    @php(wp_body_open())
    <x-ui::sidebar-provider>
      <x-ui::sidebar collapsible="icon">
        <x-ui::sidebar-header>
          <x-ui::sidebar-menu>
            <x-ui::sidebar-menu-item>
              <x-ui::sidebar-menu-button href="{{ \App\Support\PlaygroundUrls::home() }}" :active="is_front_page() || is_page('playground')" tooltip="Weblegko UI">
                <x-ui::icon name="box" />
                <span class="truncate font-semibold">Weblegko UI</span>
              </x-ui::sidebar-menu-button>
            </x-ui::sidebar-menu-item>
          </x-ui::sidebar-menu>
        </x-ui::sidebar-header>
        <x-ui::sidebar-content class="pb-8">
          @foreach ($playgroundGroups as $group => $components)
            @if ($group === 'Weblegko Addons')
              <x-ui::sidebar-separator class="my-2" />
            @endif
            <x-ui::sidebar-group>
              <x-ui::sidebar-group-label>{{ $playgroundNavigation['groups'][$group] ?? $group }}</x-ui::sidebar-group-label>
              <x-ui::sidebar-group-content>
                <x-ui::sidebar-menu>
                  @foreach ($components as $componentSlug => $componentMeta)
                    @php($isNavigationEntry = is_array($componentMeta) && isset($componentMeta['url']))
                    @php($componentLabel = $isNavigationEntry
                        ? ($playgroundNavigation['docs'][$componentSlug] ?? ($componentMeta['label'] ?? $componentSlug))
                        : (is_array($componentMeta) ? ($componentMeta['label'] ?? $componentSlug) : $componentMeta))
                    @php($componentIcon = is_array($componentMeta) ? ($componentMeta['icon'] ?? 'box') : 'box')
                    @php($componentUrl = $isNavigationEntry ? $componentMeta['url'] : \App\Support\PlaygroundUrls::path('component', ['slug' => $componentSlug]))
                    @php($componentActive = is_array($componentMeta) && isset($componentMeta['url'])
                        ? ($playgroundSlug === $componentSlug && $playgroundParent !== 'components')
                        : ($playgroundParent === 'components' && $playgroundSlug === $componentSlug))
                    <x-ui::sidebar-menu-item>
                      <x-ui::sidebar-menu-button href="{{ \App\Support\PlaygroundUrls::base() . $componentUrl }}" :active="$componentActive" :tooltip="$componentLabel">
                        <x-ui::icon name="{{ $componentIcon }}" class="size-4" />
                        <span>{{ $componentLabel }}</span>
                      </x-ui::sidebar-menu-button>
                    </x-ui::sidebar-menu-item>
                  @endforeach
                </x-ui::sidebar-menu>
              </x-ui::sidebar-group-content>
            </x-ui::sidebar-group>
          @endforeach
        </x-ui::sidebar-content>
        <x-ui::sidebar-rail />
      </x-ui::sidebar>
      <script>
        (function () {
          var key = 'weblegko-playground:sidebar-scroll';
          var el = document.querySelector('[data-slot="sidebar-content"]');
          if (!el) return;
          try {
            var saved = sessionStorage.getItem(key);
            if (saved !== null) {
              var y = parseInt(saved, 10);
              if (!isNaN(y)) el.scrollTop = y;
            }
          } catch (e) {}
          var raf = 0;
          var save = function () {
            try { sessionStorage.setItem(key, String(el.scrollTop)); } catch (e) {}
          };
          el.addEventListener('scroll', function () {
            if (raf) return;
            raf = requestAnimationFrame(function () { raf = 0; save(); });
          }, { passive: true });
          window.addEventListener('pagehide', save);
          document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'hidden') save();
          });
        })();
      </script>
      <x-ui::sidebar-inset>
        <header class="sticky top-0 z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-border bg-background/95 px-4 backdrop-blur">
          <div class="flex min-w-0 items-center gap-2">
            <x-ui::sidebar-trigger />
            <span class="truncate text-sm text-muted-foreground">{{ __('Weblegko UI Playground', 'sage') }}</span>
          </div>
          <div class="flex shrink-0 items-center gap-2">
            <x-playground.language-switcher />
            <button type="button" id="playground-theme-toggle" class="inline-flex size-8 items-center justify-center rounded-lg border border-border hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background" aria-label="{{ __('Toggle dark mode', 'sage') }}">
              <x-ui::icon name="sun" class="size-4 dark:hidden" />
              <x-ui::icon name="moon" class="hidden size-4 dark:block" />
            </button>
          </div>
        </header>
        <main id="main" class="mx-auto w-full max-w-5xl min-w-0 flex-1 p-4 md:p-6">
          @yield('content')
        </main>
        <footer class="border-t border-border px-4 py-3 md:px-6">
        </footer>
      </x-ui::sidebar-inset>
    </x-ui::sidebar-provider>
    <button type="button" id="playground-scroll-to-top" aria-label="{{ __('Back to top', 'sage') }}"
      class="group fixed bottom-[calc(1.75rem+env(safe-area-inset-bottom))] right-[calc(1.75rem+env(safe-area-inset-right))] z-50 inline-flex max-md:hidden size-10 cursor-pointer items-center justify-center rounded-full border border-border/60 bg-background/90 text-foreground shadow-sm backdrop-blur transition-all duration-200 hover:scale-105 hover:bg-accent hover:text-accent-foreground hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 active:scale-95 motion-reduce:transition-none motion-reduce:transform-none opacity-0 pointer-events-none translate-y-2"
      aria-hidden="true">
      <x-ui::icon name="arrow-up" class="size-4 transition-transform duration-200 group-hover:-translate-y-0.5 motion-reduce:transform-none" />
    </button>
    <script>
      (function () {
        var btn = document.getElementById('playground-scroll-to-top');
        if (!btn) return;
        var threshold = 300;
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var toggle = function () {
          if (window.scrollY > threshold) {
            btn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-2');
            btn.classList.add('opacity-100', 'translate-y-0');
            btn.removeAttribute('aria-hidden');
          } else {
            btn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-2');
            btn.classList.remove('opacity-100', 'translate-y-0');
            btn.setAttribute('aria-hidden', 'true');
          }
        };
        var raf = 0;
        window.addEventListener('scroll', function () {
          if (raf) return;
          raf = requestAnimationFrame(function () { raf = 0; toggle(); });
        }, { passive: true });
        btn.addEventListener('click', function () {
          window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
        });
        toggle();
      })();
    </script>
    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
