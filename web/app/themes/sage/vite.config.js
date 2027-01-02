import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';
import { fileURLToPath, URL } from 'node:url';

// Set APP_URL if it doesn't exist for Laravel Vite plugin
if (! process.env.APP_URL) {
  process.env.APP_URL = 'http://example.test';
}

const ddevHost = process.env.DDEV_HOSTNAME?.split(',')[0]?.trim();
// Keep in sync with web_extra_exposed_ports.https_port in .ddev/config.yaml.
const ddevViteHttpsPort = 5175;

// Tailwind inlines imported CSS, so Vite does not always track local component CSS files.
// Map changes in installed/template CSS files back to resources/css/app.css for CSS HMR.
function weblegkoUiCssHmr() {
  const appCssPath = fileURLToPath(new URL('./resources/css/app.css', import.meta.url));
  const generatedCssPath = fileURLToPath(new URL('./resources/css/weblegko-ui.generated.css', import.meta.url));
  const localCssPrefix = fileURLToPath(new URL('./app/UI/Components/', import.meta.url)).replace(/\\/g, '/');

  return {
    name: 'weblegko-ui-css-hmr',
    apply: 'serve',
    configureServer(server) {
      server.watcher.add([appCssPath, generatedCssPath, localCssPrefix]);
    },
    handleHotUpdate({ file, server }) {
      if (!file.endsWith('.css')) return;

      const normalized = file.replace(/\\/g, '/');
      const isLocal = normalized.startsWith(localCssPrefix);
      const isCore = normalized.includes('/weblegko-ui/resources/css/');

      if (!isLocal && !isCore && normalized !== generatedCssPath) return;

      const modules = server.moduleGraph.getModulesByFile(appCssPath);
      if (!modules || modules.size === 0) return;

      const affected = [];
      for (const mod of modules) {
        server.moduleGraph.invalidateModule(mod);
        affected.push(mod);
      }

      return affected;
    },
  };
}

export default defineConfig({
  base: '/app/themes/sage/public/build/',
  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/editor.css',
        'resources/js/editor.js',
      ],
      refresh: [
        'app/Livewire/**',
        'app/View/Components/**',
        'app/UI/Components/**/*.blade.php',
        'app/UI/Components/**/*.php',
        'lang/**',
        'resources/lang/**',
        'resources/views/**',
        'routes/**',
      ],
      assets: ['resources/images/**', 'resources/fonts/**'],
    }),

    wordpressPlugin(),

    // Generate the theme.json file in the public/build/assets directory
    // based on the Tailwind config and the theme.json file from base theme folder
    wordpressThemeJson({
      disableTailwindColors: false,
      disableTailwindFonts: false,
      disableTailwindFontSizes: false,
      disableTailwindBorderRadius: false,
    }),
    weblegkoUiCssHmr(),
  ],
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    ...(ddevHost
      ? {
          allowedHosts: [ddevHost],
          cors: { origin: `https://${ddevHost}` },
          origin: `https://${ddevHost}:${ddevViteHttpsPort}`,
          hmr: { host: ddevHost, protocol: 'wss', clientPort: ddevViteHttpsPort },
        }
      : {}),
  },
  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
      '@weblegko-ui': fileURLToPath(new URL('./vendor/weblegko/ui/resources/js', import.meta.url)),
    },
  },
})
