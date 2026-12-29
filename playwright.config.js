const fs = require('node:fs');
const path = require('node:path');
const { defineConfig } = require('@playwright/test');

const envPath = path.join(__dirname, '.env');
if (fs.existsSync(envPath)) {
    for (const line of fs.readFileSync(envPath, 'utf8').split(/\r?\n/)) {
        const match = line.match(/^([^#=]+)=(.*)$/);
        if (match && process.env[match[1]] === undefined) {
            process.env[match[1]] = match[2];
        }
    }
}

module.exports = defineConfig({
    testDir: './tests/e2e',
    fullyParallel: false,
    globalTeardown: './tests/e2e/global-teardown.js',
    reporter: [['list'], ['html', { open: 'never' }]],
    use: {
        baseURL: process.env.APP_BASE_URL || `http://127.0.0.1:${process.env.APP_PORT || 8080}`,
        browserName: 'chromium',
        channel: 'chromium',
        headless: true,
        screenshot: 'only-on-failure',
        trace: 'retain-on-failure'
    }
});
