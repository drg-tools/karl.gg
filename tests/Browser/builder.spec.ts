import { expect, test } from '@playwright/test';

test('a guest can publish an anonymous loadout with both weapons', async ({ page }) => {
    await page.goto('/build');
    await page.getByRole('button', { name: /Engineer/ }).click();
    await page.getByRole('button', { name: /Warthog/ }).click();
    await page.getByRole('button', { name: 'Overstuffed Magazine', exact: true }).click();
    await page.getByRole('button', { name: /Stunner/ }).click();

    const sections = page.getByRole('navigation', { name: 'Loadout sections' });
    await sections.getByRole('button', { name: /Secondary weapon/ }).click();
    await page.getByRole('button', { name: /Breach Cutter/ }).click();
    await page.getByRole('button', { name: 'Condensed Plasma', exact: true }).click();
    await sections.getByRole('button', { name: /Review & publish/ }).click();
    await page.getByLabel(/Loadout name/).fill('Deep dive engineer');
    await page.getByRole('button', { name: 'Publish loadout' }).click();

    await expect(page).toHaveURL(/\/preview\/\d+$/);
    await expect(page.getByRole('heading', { name: 'Deep dive engineer' })).toBeVisible();
    await expect(page.getByText('Anonymous', { exact: true })).toBeVisible();
    const primary = page.getByRole('article').filter({ hasText: 'Warthog' });
    await expect(primary.getByText('Overstuffed Magazine')).toBeVisible();
    await expect(primary.getByText('Stunner', { exact: true })).toBeVisible();
    const secondary = page.getByRole('article').filter({ hasText: 'Breach Cutter' });
    await expect(secondary.getByText('Condensed Plasma')).toBeVisible();
});
