import { test, expect } from '@playwright/test';

/**
 * Whichever moment htmx arrives, a filter swaps the listing in place
 */
test.describe('htmx start', () => {
  const htmxRequests = (page) => {
    const targets = [];
    page.on('request', (request) => {
      if (request.url().includes('category=')) {
        targets.push(request.headers()['hx-target'] ?? 'full page');
      }
    });
    return targets;
  };

  const filter = async (page) => {
    await page.locator('[data-testid^="collection-filter-category-"]').nth(1).click();
    await expect(page).toHaveURL(/category=/);
    await expect(page.locator('[data-testid^="collection-filter-category-"]').nth(1)).toHaveClass(/collection-filter--active/);
  };

  test('should start when htmx arrives after the page has been read', async ({ page }) => {
    await page.route('**/htmx.min.js', async (route) => {
      await page.waitForFunction(() => document.readyState !== 'loading');
      await route.continue();
    });
    const targets = htmxRequests(page);

    await page.goto('/blog');
    await filter(page);

    expect(targets).toEqual(['cm-p-content']);
  });

  test('should keep the page when a script inserts the listing while it is being read', async ({ page }) => {
    await page.route('**/pause.js', async (route) => {
      await page.waitForFunction(() => document.querySelector('#cm-p'));
      await route.fulfill({ contentType: 'text/javascript', body: '' });
    });
    await page.route('**/blog', async (route) => {
      const response = await route.fetch();
      const listing = (await response.text()).match(/<body[^>]*>(.*)<\/body>/s)[1];
      const insert = `document.body.append(document.createRange().createContextualFragment(${JSON.stringify(listing).replaceAll('</', '<\\/')}))`;
      await route.fulfill({
        response,
        body: `<!DOCTYPE html><body><p id="start">Start</p><script>setTimeout(() => ${insert})</script><script src="/pause.js"></script><p id="end">End</p></body>`,
      });
    });
    const targets = htmxRequests(page);

    await page.goto('/blog');
    await expect(page.locator('#start')).toBeVisible();
    await expect(page.locator('#end')).toBeVisible();
    await page.waitForFunction(() => window.htmx);
    await filter(page);

    expect(targets).toEqual(['cm-p-content']);
  });

  const ownScripts = {
    'before the listing': (url) => `<script src="${url}"></script>`,
    'later, announced by the flag': (url) => `<script>window.collectionManagerHtmxLoaded = true</script><script src="${url}" defer></script>`,
  };

  for (const [when, script] of Object.entries(ownScripts)) {
    test(`should add no second htmx to a page that loads its own ${when}`, async ({ page }) => {
      const scripts = [];
      page.on('request', (request) => {
        if (request.url().includes('htmx.min.js')) {
          scripts.push(new URL(request.url()).search);
        }
      });
      await page.route('**/blog', async (route) => {
        const response = await route.fetch();
        const html = await response.text();
        const url = html.match(/https?:[^"]*?htmx\.min\.js/)[0].replaceAll('\\', '');
        await route.fulfill({ response, body: html.replace('<head>', `<head>${script(`${url}?site`)}`) });
      });
      const targets = htmxRequests(page);

      await page.goto('/blog');
      await filter(page);

      expect(scripts).toEqual(['?site']);
      expect(targets).toEqual(['cm-p-content']);
    });
  }
});
