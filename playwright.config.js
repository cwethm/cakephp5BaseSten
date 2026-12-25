import { defineConfig, devices } from '@playwright/test';

// Run through scripts/browser/run-browser.sh, which provisions the isolated database.
const port = 8766;
const browserDb = process.env.BROWSER_DB || '';

if (!/^ld_browser_[A-Za-z0-9_]+$/.test(browserDb)) {
  throw new Error('BROWSER_DB must name an isolated ld_browser_* database; use scripts/browser/run-browser.sh.');
}

export default defineConfig({
  testDir: './tests/browser',
  forbidOnly: true,
  fullyParallel: false,
  workers: 1,
  retries: 0,
  reporter: [['list']],
  use: {
    baseURL: `http://127.0.0.1:${port}`,
    trace: 'retain-on-failure',
  },
  projects: [
    { name: 'chromium', use: { ...devices['Desktop Chrome'], viewport: { width: 1280, height: 800 } } },
  ],
  webServer: {
    command: `php -S 127.0.0.1:${port} -t webroot webroot/index.php`,
    url: `http://127.0.0.1:${port}/login`,
    reuseExistingServer: false,
    timeout: 60_000,
    env: {
      ...process.env,
      APP_ENV: 'smoke',
      DEBUG: '1',
      DB_DATABASE: browserDb,
      DB_TEST_DATABASE: browserDb,
      XDEBUG_MODE: 'off',
    },
  },
});
