import { defineConfig } from 'vitest/config';

export default defineConfig({
  test: {
    environment: 'jsdom',
    globals: true,
    include: [
      'plugins/LemonTools/tests/js/unit/**/*.test.js',
      'plugins/LemonTools/tests/js/integration/**/*.test.js',
    ],
    setupFiles: ['plugins/LemonTools/tests/js/unit/setup.js'],
  },
});
