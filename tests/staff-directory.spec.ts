import { test, expect } from '@playwright/test';

test.describe('Staff Directory', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/staff-directory/');
  });

  test('all staff cards render', async ({ page }) => {
    const cards = page.locator('.staff-card');
    await expect(cards.first()).toBeVisible();
    expect(await cards.count()).toBeGreaterThanOrEqual(6);
  });

  test('department filter shows only selected department', async ({ page }) => {
    const filter = page.locator('#staff-department-filter');
    const cards = page.locator('.staff-card');

    // Get the first non-"all" option value.
    const options = await filter.locator('option').all();
    let targetDept = '';
    for (const option of options) {
      const val = await option.getAttribute('value');
      if (val && val !== 'all') {
        targetDept = val;
        break;
      }
    }

    expect(targetDept).not.toBe('');

    await filter.selectOption(targetDept);

    const visibleCards = page.locator('.staff-card:visible');
    const count = await visibleCards.count();
    expect(count).toBeGreaterThan(0);

    for (let i = 0; i < count; i++) {
      await expect(visibleCards.nth(i)).toHaveAttribute('data-department', targetDept);
    }
  });

  test('selecting "All Departments" restores all cards', async ({ page }) => {
    const filter = page.locator('#staff-department-filter');
    const cards = page.locator('.staff-card');
    const totalBefore = await cards.count();

    // Filter to a department first.
    const options = await filter.locator('option').all();
    for (const option of options) {
      const val = await option.getAttribute('value');
      if (val && val !== 'all') {
        await filter.selectOption(val);
        break;
      }
    }

    // Restore all.
    await filter.selectOption('all');
    const visibleCards = page.locator('.staff-card:visible');
    expect(await visibleCards.count()).toBe(totalBefore);
  });

  test('keyboard navigation reaches filter and cards', async ({ page }) => {
    const filter = page.locator('#staff-department-filter');

    // Tab until the filter is focused.
    let focused = false;
    for (let i = 0; i < 20; i++) {
      await page.keyboard.press('Tab');
      if (await filter.evaluate(el => el === document.activeElement)) {
        focused = true;
        break;
      }
    }
    expect(focused).toBe(true);
  });

  test('responsive: 1 column at mobile width', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 800 });
    await page.waitForTimeout(300);

    const grid = page.locator('.staff-grid');
    const columns = await grid.evaluate(
      el => getComputedStyle(el).gridTemplateColumns
    );
    const colCount = columns.split(' ').length;
    expect(colCount).toBe(1);
  });

  test('responsive: 2 columns at tablet width', async ({ page }) => {
    await page.setViewportSize({ width: 768, height: 1024 });
    await page.waitForTimeout(300);

    const grid = page.locator('.staff-grid');
    const columns = await grid.evaluate(
      el => getComputedStyle(el).gridTemplateColumns
    );
    const colCount = columns.split(' ').length;
    expect(colCount).toBe(2);
  });

  test('responsive: 3 columns at desktop width', async ({ page }) => {
    await page.setViewportSize({ width: 1200, height: 900 });
    await page.waitForTimeout(300);

    const grid = page.locator('.staff-grid');
    const columns = await grid.evaluate(
      el => getComputedStyle(el).gridTemplateColumns
    );
    const colCount = columns.split(' ').length;
    expect(colCount).toBe(3);
  });
});
