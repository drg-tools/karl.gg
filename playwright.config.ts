import { defineConfig } from '@playwright/test';

const baseURL = 'http://127.0.0.1:8765';

export default defineConfig({
    testDir: './tests/Browser',
    workers: 1,
    forbidOnly: !!process.env.CI,
    use: {
        baseURL,
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
    },
    webServer: {
        command: 'sh tests/Browser/serve.sh',
        url: baseURL + '/build',
        env: { APP_URL: baseURL },
        gracefulShutdown: { signal: 'SIGTERM', timeout: 5000 },
    },
});
