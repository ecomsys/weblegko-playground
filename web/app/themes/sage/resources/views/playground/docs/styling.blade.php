<x-playground.docs-page
  title="Styling"
  description="Tailwind CSS 4 integration, CSS variables, class merging and rem-based sizing."
>
  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tailwind CSS 4</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI is built for Tailwind CSS 4. The package ships raw CSS and Blade templates with Tailwind
      utility classes. Your theme runs Tailwind through Vite and compiles only the classes that Tailwind finds
      in the scanned files. The required import sequence is:
    </p>
    <x-playground.doc-code title="resources/css/app.css">
@verbatim
@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";

@source "../../vendor/weblegko/ui/resources/views/**/*.blade.php";
@source "../../vendor/weblegko/ui/src/**/*.php";
@source "../../vendor/weblegko/ui/resources/js/**/*.js";
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Keep the library import after the core Tailwind imports. The
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code>
      lines tell Tailwind to scan the package templates, PHP component classes and JavaScript modules.
      The package CSS also contains its own source paths, but adding explicit paths in the theme is the
      documented setup used by the Playground.
    </p>
    <x-playground.note title="Why raw files?">
      The package does not publish a compiled CSS bundle. It is compiled together with the theme styles by
      Vite and Tailwind CSS 4, which lets your theme tokens, plugins and custom utilities share one build.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">CSS variables and design tokens</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      defines the palette in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code>
      and overrides it in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>.
      The values are declared with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">oklch()</code>.
      A <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;theme inline</code>
      block maps them to Tailwind utilities such as <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">bg-background</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">text-foreground</code> and
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">bg-primary</code>.
    </p>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Token</th>
            <th class="px-3 py-2 font-medium">Used for</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--background, --foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Page background and main text color.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--card, --card-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Card surfaces and text on cards.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--popover, --popover-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Popovers, menus, dialogs and floating panels.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--primary, --primary-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Primary actions and filled controls.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--secondary, --secondary-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Secondary actions and surfaces.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--muted, --muted-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Muted backgrounds, notes, disabled and helper text.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--accent, --accent-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Hover and selected surfaces.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--destructive</td>
            <td class="px-3 py-2 text-muted-foreground">Destructive actions, invalid states and error messages.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--border, --input, --ring</td>
            <td class="px-3 py-2 text-muted-foreground">Borders, form control borders and focus rings.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--chart-1 … --chart-5</td>
            <td class="px-3 py-2 text-muted-foreground">Chart series colors.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--radius</td>
            <td class="px-3 py-2 text-muted-foreground">Base radius. The radius scale is calculated from it.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--sidebar-*</td>
            <td class="px-3 py-2 text-muted-foreground">Sidebar background, borders, accent, primary and ring tokens.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The default radius is <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">0.625rem</code>.
      The theme computes <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">--radius-sm</code>
      through <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">--radius-4xl</code>
      with ratios of the base variable, so changing one value updates all component radii.
      To customize colors, override the variables in your own CSS after the library import:
    </p>
    <x-playground.doc-code title="resources/css/app.css">
@verbatim
:root {
  --primary: oklch(0.54 0.21 262);
  --primary-foreground: oklch(0.985 0 0);
  --ring: oklch(0.65 0.15 262);
  --radius: 0.75rem;
}

.dark {
  --primary: oklch(0.72 0.17 262);
  --primary-foreground: oklch(0.145 0 0);
}
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Because the color utilities use the CSS variables through
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;theme inline</code>,
      components that use <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">bg-primary</code>
      or <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">text-primary</code>
      update automatically. See Theming for dark mode setup and palette guidance.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tailwind Merge</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Every component merges its default classes with the user
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code>
      attribute through <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tales-from-a-dev/tailwind-merge-php</code>.
      The merge follows Tailwind class groups: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-4</code>
      with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-6</code> becomes
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-6</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">px-2.5</code> with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">px-8</code> becomes
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">px-8</code>.
      Modifiers, arbitrary values and state variants are supported.
    </p>
    <x-playground.doc-code title="PHP helpers">
@verbatim
// In a Blade template: $attributes->twMerge([...]) is used by component views.
// In a component class:
return $this->cx('base-class', $this->resolveVariant(...));

// In plain PHP:
use Weblegko\UI\Support\ClassNames;

$class = ClassNames::merge('bg-muted px-2', 'bg-primary px-4');
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Add custom class groups in the package config when your project has non-standard utilities:
    </p>
    <x-playground.doc-code title="config/weblegko-ui.php">
@verbatim
'class_groups' => [
    'my-size' => [['my-size' => ['sm', 'lg']]],
],
@endverbatim
    </x-playground.doc-code>
    <x-playground.note>
      When a class is generated only from configuration, Tailwind may not see it during scanning. Add your
      config path to the theme <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code>
      list or write the class directly in a Blade/PHP file if it is missing from the compiled CSS.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">REM scaling</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Components use rem-based Tailwind utilities. To make the whole interface scale with the viewport,
      the Playground layout contains a script that sets the root
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">font-size</code>
      on wide screens. The script uses <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">BASE_FONT: 16</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">BREAKPOINT: 1440</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">DESIGN_WIDTH: 1440</code>:
    </p>
    <x-playground.doc-code title="layouts/app.blade.php — Playground scaling script">
@verbatim
var CONFIG = {
  ENABLE_VIEWPORT_SCALE: true,
  BREAKPOINT: 1440,
  DESIGN_WIDTH: 1440,
  BASE_FONT: 16
};
// On resize and on load:
if (window.innerWidth >= BREAKPOINT) {
  document.documentElement.style.fontSize =
    (BASE_FONT * (window.innerWidth / BREAKPOINT)) + 'px';
} else {
  document.documentElement.style.fontSize = BASE_FONT + 'px';
}
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      This script is a Playground example, not a package feature. To keep the interface aligned when root
      font-size changes, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      also defines rem versions of common 1px utilities:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">border</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">outline</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ring-1</code>–<code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ring-3</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">h-px</code> and
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">w-px</code>.
      The floating positioner reads the root font-size for tooltip offsets. Avoid fixed pixel values in custom
      interface classes when your project uses root font-size scaling.
    </p>
  </section>
</x-playground.docs-page>
