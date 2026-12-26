import { test, expect } from '@playwright/test';

/**
 * After each control, the visitor gets the number of results and the first one,
 * on the screen and through the focus.
 */
test.describe('Results after a swap', () => {
  test.use({ viewport: { width: 390, height: 844 } });

  const results = (page) => page.locator('[data-testid="collection-results"]');
  const firstTitle = (page) => page.locator('.collection-item__title').first();

  // As tall as twenty filter options, enough to push the results below the screen
  const open = async (page) => {
    await page.goto('/blog');
    await page.addStyleTag({ content: '.collection-filters { min-height: 800px }' });
  };

  const swap = async (page, use) => {
    const settled = page.evaluate(() => new Promise((resolve) => {
      document.body.addEventListener('htmx:afterSettle', () => resolve(), { once: true });
    }));
    await use();
    await settled;
  };

  const search = async (page, term) => {
    await page.fill('[data-testid="collection-search-input"]', term);
    await page.press('[data-testid="collection-search-input"]', 'Enter');
  };

  const controls = {
    'a filter': (page) => page.locator('[data-testid^="collection-filter-category-"]').nth(1).press('Enter'),
    'a search': (page) => search(page, 'design'),
    'a page change': (page) => page.locator('[data-testid="collection-pagination-next"]').press('Enter'),
  };

  for (const [name, use] of Object.entries(controls)) {
    test(`should show and announce the results after ${name}`, async ({ page }) => {
      await open(page);
      await swap(page, () => use(page));

      await expect(firstTitle(page)).toBeInViewport();
      await expect(results(page)).toBeInViewport();
      await expect(results(page)).toBeFocused();
      await expect(results(page)).toHaveText(/^\d+ results?$/);
    });
  }

  test('should announce that a search has no results', async ({ page }) => {
    await open(page);
    await swap(page, () => search(page, 'xyznonexistentterm'));

    await expect(page.locator('[data-testid="collection-empty"]')).toBeInViewport();
    await expect(page.getByRole('heading', { name: 'No items found' })).toBeFocused();
  });

  test('should keep the sort control focused and on the screen', async ({ page }) => {
    await open(page);
    const select = page.locator('[data-testid="collection-sorting-select"]');
    await select.focus();
    await swap(page, () => select.selectOption('title:asc'));

    await expect(select).toBeFocused();
    await expect(select).toBeInViewport({ ratio: 1 });
    await expect(firstTitle(page)).toBeInViewport();
  });
});
