import { test, expect } from '@playwright/test';

test.describe('Contact Form', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/contact/');
  });

  test('form renders with all fields', async ({ page }) => {
    await expect(page.locator('#contact-name')).toBeVisible();
    await expect(page.locator('#contact-email')).toBeVisible();
    await expect(page.locator('#contact-subject')).toBeVisible();
    await expect(page.locator('#contact-message')).toBeVisible();
    await expect(page.locator('.contact-form__submit')).toBeVisible();
  });

  test('submit empty form shows validation errors', async ({ page }) => {
    await page.locator('.contact-form__submit').click();

    // Client-side validation should set aria-invalid on required fields.
    await expect(page.locator('#contact-name')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('#contact-email')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('#contact-message')).toHaveAttribute('aria-invalid', 'true');
  });

  test('error messages linked via aria-describedby', async ({ page }) => {
    await page.locator('.contact-form__submit').click();

    const nameInput = page.locator('#contact-name');
    await expect(nameInput).toHaveAttribute('aria-invalid', 'true');

    const describedBy = await nameInput.getAttribute('aria-describedby');
    expect(describedBy).toBeTruthy();

    const errorEl = page.locator(`#${describedBy}`);
    await expect(errorEl).toBeVisible();
    await expect(errorEl).not.toBeEmpty();
  });

  test('submit valid data shows success message', async ({ page }) => {
    await page.locator('#contact-name').fill('Jane Doe');
    await page.locator('#contact-email').fill('jane@example.com');
    await page.locator('#contact-subject').selectOption('general');
    await page.locator('#contact-message').fill('This is a test message.');

    await page.locator('.contact-form__submit').click();

    // Server-side processing — page reloads with success.
    await expect(page.locator('.contact-form__status--success')).toBeVisible();
  });

  test('responsive: form renders at mobile width', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 800 });
    await expect(page.locator('.contact-form')).toBeVisible();
    await expect(page.locator('#contact-name')).toBeVisible();
  });

  test('responsive: form renders at tablet width', async ({ page }) => {
    await page.setViewportSize({ width: 768, height: 1024 });
    await expect(page.locator('.contact-form')).toBeVisible();
    await expect(page.locator('#contact-name')).toBeVisible();
  });

  test('responsive: form renders at desktop width', async ({ page }) => {
    await page.setViewportSize({ width: 1200, height: 900 });
    await expect(page.locator('.contact-form')).toBeVisible();
    await expect(page.locator('#contact-name')).toBeVisible();
  });
});
