import { expect, test } from '@playwright/test';

test('the builder opens with the weapons and upgrades picked in the calculator', async ({ page }) => {
    await page.goto('/calculator');
    await page.getByRole('button', { name: 'Engineer' }).click();
    await page.getByRole('button', { name: /Warthog/ }).click();
    await page.getByRole('button', { name: /Loaded Shells/ }).click();
    await page.getByRole('button', { name: /Mini Shells/ }).click();
    await page.getByRole('button', { name: /Breach Cutter/ }).click();
    await page.getByRole('button', { name: /Prolonged Power Generation/ }).click();
    await page.getByRole('link', { name: 'Use in builder' }).click();

    const sections = page.getByRole('navigation', { name: 'Loadout sections' });
    await expect(sections.getByText('Engineer')).toBeVisible();
    await expect(page.getByRole('button', { name: /Warthog/, pressed: true })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Loaded Shells', pressed: true })).toBeVisible();
    await expect(page.getByRole('button', { name: /Mini Shells/, pressed: true })).toBeVisible();
    await sections.getByRole('button', { name: /Secondary weapon/ }).click();
    await expect(page.getByRole('button', { name: /Breach Cutter/, pressed: true })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Prolonged Power Generation', pressed: true })).toBeVisible();
});
