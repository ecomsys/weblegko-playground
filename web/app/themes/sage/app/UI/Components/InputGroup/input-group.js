// InputGroup addon: clicking the addon focuses the control unless a button/link was clicked.
export function register(Alpine) {
  Alpine.data('uiInputGroupAddon', () => ({
    focusInput(event) {
      if (event.target.closest('button, a, input, textarea, select')) return;
      const root = this.$el.closest('[data-slot="input-group"]');
      root?.querySelector('[data-slot="input-group-control"]')?.focus();
    },
  }));
}
