import { defineConfig } from '@playwright/test';

if (!process.env.PLAYWRIGHT_BASE_URL) {
  throw new Error('Set PLAYWRIGHT_BASE_URL, e.g. https://drupal-starter.lndo.site');
}

export default defineConfig({
  testDir: './tests/e2e',
  outputDir: './private/tmp/browser-results',
  workers: 1,
  retries: 0,
  reporter: 'list',
  use: {
    baseURL: process.env.PLAYWRIGHT_BASE_URL,
    browserName: 'chromium',
    headless: true,
    ignoreHTTPSErrors: true,
    locale: 'en-GB',
    screenshot: 'only-on-failure',
  },
  projects: [
    { name: 'desktop', use: { viewport: { width: 1280, height: 900 } } },
    { name: 'mobile', use: { viewport: { width: 390, height: 844 } } },
  ],
});
