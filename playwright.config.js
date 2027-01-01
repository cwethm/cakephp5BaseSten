import { defineConfig, devices } from '@playwright/test';
import { realpathSync } from 'node:fs';
import { join } from 'node:path';

// Run through scripts/browser/run-browser.sh, which provisions the isolated database.
const port = 8766;
const browserDb = process.env.BROWSER_DB || '';

if (!/^ld_browser_[A-Za-z0-9_]+$/.test(browserDb)) {
  throw new Error('BROWSER_DB must name an isolated ld_browser_* database; use scripts/browser/run-browser.sh.');
}

// DATABASE_URL and DATABASE_TEST_URL would override DB_DATABASE below and point the server at another database.
if (process.env.DATABASE_URL || process.env.DATABASE_TEST_URL) {
  throw new Error('Unset DATABASE_URL and DATABASE_TEST_URL; they override the isolated ld_browser_* database.');
}

const root = process.env.LD_ISOLATED_ROOT;
const isolated = root !== undefined;
const artifacts = isolated ? join(root, 'state', 'playwright') : undefined;
const chromium = process.env.LD_ISOLATED_CHROMIUM;
if (isolated && (
  process.env.LD_ISOLATED_TARGET !== 'browser' ||
  browserDb !== process.env.LD_ISOLATED_BROWSER_DB ||
  realpathSync(process.cwd()) !== join(root, 'checkout') ||
  realpathSync(artifacts) !== artifacts ||
  chromium !== join(root, 'state', 'chromium') ||
  realpathSync(chromium) !== chromium
)) {
  throw new Error('Playwright requires the verified private browser context.');
}

export default defineConfig({
  testDir: './tests/browser',
  ...(isolated ? { outputDir: artifacts } : {}),
  forbidOnly: true,
  fullyParallel: false,
  workers: 1,
  retries: 0,
  reporter: [['list']],
  use: {
    baseURL: `http://127.0.0.1:${port}`,
    trace: 'retain-on-failure',
    ...(isolated ? {
      serviceWorkers: 'block',
      launchOptions: {
        executablePath: chromium,
        args: ['--disable-quic', '--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1'],
      },
    } : {}),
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
