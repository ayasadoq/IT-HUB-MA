const { randomUUID } = require('node:crypto');
const { expect } = require('@playwright/test');

async function createAndLogin(page) {
    const suffix = randomUUID();
    const user = {
        name: `E2E User ${suffix}`,
        email: `e2e-${suffix}@example.test`,
        password: `E2E-${suffix}-Password!`
    };

    await page.goto('/auth/register.php');
    await page.locator('input[name="full_name"]').fill(user.name);
    await page.locator('input[name="email"]').fill(user.email);
    await page.locator('input[name="password"]').fill(user.password);
    await page.locator('button[type="submit"]').click();
    await expect(page.getByText('Account created! You can now login.')).toBeVisible();

    await page.goto('/auth/login.php');
    await page.locator('input[name="email"]').fill(user.email);
    await page.locator('input[name="password"]').fill(user.password);
    await page.locator('button[type="submit"]').click();
    await expect(page).toHaveURL(/\/auth\/dashboard\.php$/);

    return user;
}

module.exports = { createAndLogin };
