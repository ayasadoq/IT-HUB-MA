const { test, expect } = require('@playwright/test');

test('an administrator can create, edit, and delete an event', async ({ page }) => {
    const adminUsername = process.env.ADMIN_USERNAME;
    const adminPassword = process.env.ADMIN_PASSWORD;
    expect(adminUsername, 'ADMIN_USERNAME must be configured in .env').toBeTruthy();
    expect(adminPassword, 'ADMIN_PASSWORD must be configured in .env').toBeTruthy();

    const title = `E2E Event ${Date.now()}`;
    const updatedTitle = `${title} Updated`;
    await page.goto('/admin/login.php');
    await page.locator('input[name="username"]').fill(adminUsername);
    await page.locator('input[name="password"]').fill(adminPassword);
    await page.locator('button[type="submit"]').click();
    await expect(page).toHaveURL(/\/admin\/dashboard\.php$/);

    await page.goto('/admin/events_manage.php');
    await page.getByRole('button', { name: /INITIALIZE NEW EVENT/ }).click();
    const modal = page.locator('#eventModal');
    await modal.locator('input[name="title"]').fill(title);
    await modal.locator('select[name="category_id"]').selectOption('1');
    await modal.locator('input[name="event_date"]').fill('2027-01-15T12:00');
    await modal.locator('input[name="location"]').fill('E2E Test Location');
    await modal.locator('input[name="price"]').fill('0');
    await modal.locator('input[name="max_capacity"]').fill('5');
    await modal.locator('textarea[name="description"]').fill('Created by the E2E suite');
    await modal.getByRole('button', { name: 'EXECUTE LAUNCH' }).click();

    let row = page.locator('tr').filter({ hasText: title });
    await expect(row).toHaveCount(1);
    await row.locator('a.btn-outline-info').click();
    await expect(page.locator('#eventModal')).toBeVisible();
    await page.locator('#eventModal input[name="title"]').fill(updatedTitle);
    await page.locator('#eventModal').getByRole('button', { name: 'SAVE EVENT' }).click();
    row = page.locator('tr').filter({ hasText: updatedTitle });
    await expect(row).toHaveCount(1);

    page.on('dialog', dialog => dialog.accept());
    await row.locator('button.btn-outline-danger').click();
    await expect(page.locator('tr').filter({ hasText: updatedTitle })).toHaveCount(0);
});
