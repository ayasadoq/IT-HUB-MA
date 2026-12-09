const { test, expect } = require('@playwright/test');
const { createAndLogin } = require('./helpers');

test('a member can create an account, access the dashboard, and log out', async ({ page }) => {
    const user = await createAndLogin(page);

    await expect(page.getByRole('heading', { name: `WELCOME BACK, ${user.name}` })).toBeVisible();
    await expect(page.getByText("You haven't registered for any events yet.")).toBeVisible();
    await expect(page.locator('body')).not.toContainText('Warning:');
    const stylesheetHref = await page.locator('link[href*="assets/css/style.css"]').getAttribute('href');
    const stylesheet = await page.request.get(new URL(stylesheetHref, page.url()).toString());
    expect(stylesheet.status()).toBe(200);

    await page.goto('/auth/logout.php');
    await page.goto('/auth/dashboard.php');
    await expect(page).toHaveURL(/\/auth\/login\.php$/);

    await page.locator('input[name="email"]').fill(user.email);
    await page.locator('input[name="password"]').fill('incorrect-password');
    await page.locator('button[type="submit"]').click();
    await expect(page.getByText(/Invalid credentials/)).toBeVisible();
});
