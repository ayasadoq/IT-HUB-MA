const { test, expect } = require('@playwright/test');

test('forms without a CSRF token are rejected', async ({ request }) => {
    const login = await request.post('/admin/login.php', {
        form: { username: 'someone', password: 'something' }
    });
    expect(login.status()).toBe(403);

    const registration = await request.post('/api/register_event.php', {
        form: { event_id: '1', full_name: 'E2E User', email: 'e2e-csrf@example.test' }
    });
    expect(registration.status()).toBe(403);
});

test('internal files are not served and security headers are present', async ({ request }) => {
    for (const path of ['/config/database.php', '/includes/csrf.php']) {
        expect((await request.get(path)).status()).toBe(403);
    }

    const home = await request.get('/');
    expect(home.ok()).toBeTruthy();
    expect(home.headers()['x-content-type-options']).toBe('nosniff');
    expect(home.headers()['x-frame-options']).toBe('SAMEORIGIN');
    expect(home.headers()['x-powered-by']).toBeUndefined();
    expect(home.headers()['set-cookie'] || '').toMatch(/HttpOnly/i);
});

test('the administration requires a login', async ({ request }) => {
    const response = await request.get('/admin/dashboard.php', { maxRedirects: 0 });
    expect(response.status()).toBe(302);
    expect(response.headers().location).toContain('login.php');
});
