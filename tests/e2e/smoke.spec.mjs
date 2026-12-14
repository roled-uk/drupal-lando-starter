import { test, expect } from '@playwright/test';

test('the front page loads and shows the site name', async ({ page }) => {
  const response = await page.goto('/');

  expect(response.status()).toBe(200);
  await expect(page.getByRole('link', { name: 'Drupal starter', exact: true })).toBeVisible();
});

test('anonymous visitors can see the login form', async ({ page }) => {
  await page.goto('/user/login');

  await expect(page.getByLabel('Username', { exact: true })).toBeVisible();
  await expect(page.getByLabel('Password', { exact: true })).toBeVisible();
  await expect(page.getByRole('button', { name: 'Log in', exact: true })).toBeVisible();
});

test('anonymous visitors cannot access administration', async ({ page }) => {
  const response = await page.goto('/admin');

  expect(response.status()).toBe(403);
  await expect(page.getByRole('heading', { name: 'Access denied', exact: true })).toBeVisible();
});

test('the default administrator can log in and access configuration', async ({ page }) => {
  await page.goto('/user/login');
  await page.getByLabel('Username', { exact: true }).fill('admin');
  await page.getByLabel('Password', { exact: true }).fill('admin');
  await page.getByRole('button', { name: 'Log in', exact: true }).click();
  // Pathauto aliases the account page, so wait to leave the login form instead.
  await page.waitForURL((url) => !url.pathname.startsWith('/user/login'));

  const response = await page.goto('/admin/config');

  expect(response.status()).toBe(200);
  await expect(page.getByRole('heading', { name: 'Configuration', exact: true })).toBeVisible();
});
