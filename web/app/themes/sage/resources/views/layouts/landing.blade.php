<?php
  $playgroundContent = app(\App\Content\ContentRepository::class);
  $playgroundNavigation = $playgroundContent->navigation();
?>
<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
      (function () {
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
    <div class="flex min-h-screen flex-col">
      <header class="sticky top-0 z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-border bg-background/95 px-4 backdrop-blur">
        <div class="flex min-w-0 items-center gap-10">
          <a href="{{ \App\Support\PlaygroundUrls::home() }}" class="flex items-center gap-2 font-semibold text-foreground">
            <x-ui::icon name="box" class="size-4" />
            <span class="truncate">Weblegko UI</span>
          </a>
          <nav class="hidden items-center gap-6 text-sm md:flex">
            <a href="{{ \App\Support\PlaygroundUrls::base() . '/docs/' }}" class="text-muted-foreground transition-colors hover:text-foreground">{{ __('Documentation', 'sage') }}</a>
            <a href="{{ \App\Support\PlaygroundUrls::components() }}" class="text-muted-foreground transition-colors hover:text-foreground">{{ __('Components', 'sage') }}</a>
          </nav>
        </div>
        <div class="flex shrink-0 items-center gap-2">
          <x-playground.language-switcher />
          <button type="button" id="playground-theme-toggle" class="inline-flex size-8 items-center justify-center rounded-lg border border-border hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background" aria-label="{{ __('Toggle dark mode', 'sage') }}">
            <x-ui::icon name="sun" class="size-4 dark:hidden" />
            <x-ui::icon name="moon" class="hidden size-4 dark:block" />
          </button>
        </div>
      </header>

      <main id="main" class="flex-1">
        <div class="mx-auto w-full max-w-6xl px-4 pb-12 pt-0 md:px-6 md:pb-20 md:pt-0">
          @yield('content')
        </div>
      </main>

      <footer class="border-t border-border bg-muted/30">
        <div class="mx-auto w-full max-w-6xl px-4 py-12 md:px-6 md:py-16">
          <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <div class="space-y-2">
              <div class="flex items-center gap-2 font-semibold text-foreground">
                <x-ui::icon name="box" class="size-4" />
                Weblegko UI
              </div>
              <p class="text-sm leading-relaxed text-muted-foreground">Blade UI components for WordPress, Sage and Acorn.</p>
            </div>
            <nav class="space-y-3">
              <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">{{ __('Links', 'sage') }}</p>
              <ul class="space-y-2 text-sm">
                <li><a href="{{ \App\Support\PlaygroundUrls::base() . '/docs/' }}" class="text-muted-foreground transition-colors hover:text-foreground">{{ __('Documentation', 'sage') }}</a></li>
                <li><a href="{{ \App\Support\PlaygroundUrls::components() }}" class="text-muted-foreground transition-colors hover:text-foreground">{{ __('Components', 'sage') }}</a></li>
              </ul>
            </nav>
            <div class="space-y-3">
              <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Stack</p>
              <p class="text-sm leading-relaxed text-muted-foreground">PHP 8.4+, Sage 11, Acorn 6, Tailwind CSS 4, Alpine.js, Composer.</p>
            </div>
          </div>
          <div class="mt-10 border-t border-border pt-6 text-xs text-muted-foreground">
            Blade UI components for WordPress, Sage and Acorn.
          </div>
        </div>
      </footer>
    </div>
    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
