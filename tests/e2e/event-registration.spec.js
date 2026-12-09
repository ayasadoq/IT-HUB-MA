const { test, expect } = require('@playwright/test');
const { createAndLogin } = require('./helpers');

test('a member can filter events, toggle a favorite, register, and retrieve the real ticket', async ({ page }) => {
    const user = await createAndLogin(page);

    await page.goto('/events.php?category=1');
    await expect(page.locator('.category-filter.active')).toHaveAttribute('data-category', '1');
    await expect(page.locator('.event-card-wrapper:visible')).toHaveCount(3);
    await page.locator('#searchQuery').fill('Kubernetes');
    await expect(page.locator('.event-card-wrapper:visible')).toHaveCount(1);

    await page.goto('/event_details.php?id=1');
    await expect(page.getByRole('heading', { name: 'Kubernetes Workshop 2027' })).toBeVisible();
    await page.locator('#favoriteBtn').click();
    await expect(page.locator('#favoriteBtn')).toHaveAttribute('data-is-favorite', '1');
    await page.locator('#favoriteBtn').click();
    await expect(page.locator('#favoriteBtn')).toHaveAttribute('data-is-favorite', '0');

    await page.locator('form#registrationForm input[name="full_name"]').fill(user.name);
    await page.locator('form#registrationForm input[name="email"]').fill(user.email);
    await page.locator('form#registrationForm button[type="submit"]').click();
    await expect(page).toHaveURL(/\/ticket\.php\?code=ITHUB-/);
    await expect(page.getByRole('heading', { name: 'Kubernetes Workshop 2027' })).toBeVisible();
    await expect(page.getByText(user.name)).toBeVisible();

    await page.goto('/auth/dashboard.php');
    await expect(page.getByRole('heading', { name: 'Kubernetes Workshop 2027' })).toBeVisible();
    await expect(page.getByText("You haven't added any favorites yet.")).toBeVisible();

    const invalidTicket = await page.goto('/ticket.php?code=INVALID-E2E-CODE');
    expect(invalidTicket.status()).toBe(404);
    await expect(page.getByText('Ticket not found.')).toBeVisible();
});
