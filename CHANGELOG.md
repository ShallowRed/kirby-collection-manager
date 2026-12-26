# Changelog

## 1.2.0 — 2026-12-26

### Added

- The default items snippet shows the number of results above the list, without any setting. The text is the `collection.results` translation. Custom items snippets receive it in `$resultsText`, and `$resultsAttrs` for the element that takes the focus.
- Filter labels: `optionLabels` gives a label to the stored values of a taxonomy and sets their order, and `allLabel` names the link that removes the filter.

### Fixed

- After a filter, a search or a page change, the page scrolls to the results, and the default items snippet moves the focus to their number, so that screen readers announce it. On a phone, the filters pushed the results below the screen and the focus went back to the start of the page.
- After a sort, the page scrolls to the sort control, which stays on the screen with the first results.
- htmx starts on every page. It arrived between `DOMContentLoaded` and the `load` event on most pages, never started, and each filter, search, sort or pagination link reloaded the whole page.
- The bundled htmx, with its history setting, is left out when the page has already loaded its own.
- The names of the page links and of the pagination follow the language of the page. The new `collection.pagination.label` translation names the pagination.
- The README gives the right config key to override translations, and how to choose the language of a site without `languages`.
- A param written as a list (`?q[]=x`, `?category[]=design`) counts as absent, for the search, the filters, the sorting, the pagination and the legacy `htmx` param. In the search, a filter or the sorting, it stopped the page with an error 500.

## 1.1.0 — 2026-07-07

### Added

- `classes` config map: append custom utility classes (Tailwind, UnoCSS,
  DaisyUI…) to every element the plugin renders, while keeping the default
  BEM classes intact. Keys cover wrapper, search, filters, sorting, items,
  item, empty state, pagination and indicator.
- `enableCss` config: auto-inject the bundled stylesheet once per page.
- Default styles for the sorting control and the multi-select active pill
  (small × indicator).

### Changed

- The bundled stylesheet is wrapped in the `collection-manager` cascade
  layer: any unlayered site rule now overrides it without specificity fights.
- Manual dark mode also honors `[data-theme="dark"]`.
- The demo showcases the `classes` map with DaisyUI on top of the default
  stylesheet.

## 1.0.0 — 2026-07-07

First tagged release. Consolidates the plugin on a single, tested pipeline.

### Added

- Visitor-facing sorting UI (`sorting.options` whitelist + `enableSorting`),
  with `field:direction` option keys.
- Multi-select taxonomy filters (`'multiple' => true`), comma-separated param.
- Out-of-range pagination pages are clamped instead of rendering an error page.
- Fragment responses send `Vary: HX-Target`; search input capped at 100 chars.
- Search and sorting forms preserve the other active params via hidden inputs.

### Changed

- **htmx fragment detection now uses the `HX-Target` header** instead of an
  `htmx` query param. Generated URLs are clean and reloadable; the legacy
  param is still honored for old links.
- Filter options are built from the configured collection, not from
  `$page->children()` — custom collections now get correct filters.
- Generated URLs only carry params owned by the instance; unrelated query
  params are no longer reflected into links.
- `hasActiveFilters` only considers the search and configured filter params.
- Back/forward navigation refetches state (htmx history cache disabled).
- The demo runs through Kirby's router and uses the plugin's real snippets.

### Fixed

- `$page->collectionManager()` page/site methods (previously fatal).
- Missing space before attributes in the default item snippet
  (`<article`/`<img`/`<time` rendered as invalid HTML).
- Item date displayed unformatted in the default item snippet.
- Isotope module loaded from a hardcoded path incompatible with composer
  installs.

### Removed

- The unfinished parallel pipeline (`processWithQuery`, `ResponseFactory`,
  `SnippetRenderer`, `RequestDetector`, response handlers), unused config
  DTOs and exceptions, and the never-wired `EventDispatcher`/`DebugCollector`
  (the documented hooks and debug mode never fired).
- Duplicate snippet controllers that recomputed and overrode controller data.
- Legacy pre-htmx JavaScript (`lib/index.legacy.js` and friends) and the v1
  stylesheet (the CSS-variables stylesheet is now `collection-manager.css`).
- Legacy JSON response mode (`?json`).
