import { test, expect } from '@playwright/test';

test.describe('FAQ Accordion', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/resources/');
  });

  test('all FAQ items render', async ({ page }) => {
    const items = page.locator('.faq-item');
    await expect(items.first()).toBeVisible();
    expect(await items.count()).toBeGreaterThanOrEqual(1);
  });

  test('all panels start collapsed', async ({ page }) => {
    const triggers = page.locator('.faq-item__trigger');
    const count = await triggers.count();

    for (let i = 0; i < count; i++) {
      await expect(triggers.nth(i)).toHaveAttribute('aria-expanded', 'false');
    }

    const panels = page.locator('.faq-item__panel');
    for (let i = 0; i < await panels.count(); i++) {
      await expect(panels.nth(i)).toHaveAttribute('hidden', '');
    }
  });

  test('click expands and collapses a panel', async ({ page }) => {
    const trigger = page.locator('.faq-item__trigger').first();
    const panelId = await trigger.getAttribute('aria-controls');
    const panel = page.locator(`#${panelId}`);

    // Expand.
    await trigger.click();
    await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    await expect(panel).not.toHaveAttribute('hidden', '');

    // Collapse.
    await trigger.click();
    await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    await expect(panel).toHaveAttribute('hidden', '');
  });

  test('keyboard: Enter opens and closes', async ({ page }) => {
    const trigger = page.locator('.faq-item__trigger').first();
    const panelId = await trigger.getAttribute('aria-controls');
    const panel = page.locator(`#${panelId}`);

    await trigger.focus();
    await page.keyboard.press('Enter');
    await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    await expect(panel).not.toHaveAttribute('hidden', '');

    await page.keyboard.press('Enter');
    await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    await expect(panel).toHaveAttribute('hidden', '');
  });

  test('keyboard: Space opens and closes', async ({ page }) => {
    const trigger = page.locator('.faq-item__trigger').first();
    const panelId = await trigger.getAttribute('aria-controls');
    const panel = page.locator(`#${panelId}`);

    await trigger.focus();
    await page.keyboard.press('Space');
    await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    await expect(panel).not.toHaveAttribute('hidden', '');

    await page.keyboard.press('Space');
    await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    await expect(panel).toHaveAttribute('hidden', '');
  });

  test('ARIA: triggers have aria-controls pointing to valid panels', async ({ page }) => {
    const triggers = page.locator('.faq-item__trigger');
    const count = await triggers.count();

    for (let i = 0; i < count; i++) {
      const controlsId = await triggers.nth(i).getAttribute('aria-controls');
      expect(controlsId).toBeTruthy();

      const panel = page.locator(`#${controlsId}`);
      await expect(panel).toHaveCount(1);
    }
  });

  test('ARIA: panels have role="region" and aria-labelledby', async ({ page }) => {
    const panels = page.locator('.faq-item__panel');
    const count = await panels.count();

    for (let i = 0; i < count; i++) {
      await expect(panels.nth(i)).toHaveAttribute('role', 'region');

      const labelledBy = await panels.nth(i).getAttribute('aria-labelledby');
      expect(labelledBy).toBeTruthy();

      const trigger = page.locator(`#${labelledBy}`);
      await expect(trigger).toHaveCount(1);
    }
  });
});
