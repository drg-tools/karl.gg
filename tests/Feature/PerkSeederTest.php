<?php

namespace Tests\Feature;

use App\Models\Perk;
use Database\Seeders\PerkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerkSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrations_load_every_perk_with_an_icon_and_a_valid_type(): void
    {
        $perks = Perk::all();

        $this->assertCount(33, $perks);
        $this->assertSame(['active' => 13, 'passive' => 20], $perks->countBy('type')->sortKeys()->all());
        foreach ($perks as $perk) {
            $this->assertFileExists(public_path(ltrim($perk->iconUrl(), '/')), $perk->name);
        }
    }

    public function test_reseeding_updates_perks_in_place_and_keeps_their_ids(): void
    {
        $perk = Perk::where('name', 'Born Ready')->firstOrFail();
        $perk->update(['description' => 'Outdated text']);

        (new PerkSeeder)->run();

        $this->assertSame(33, Perk::count());
        $this->assertNotSame('Outdated text', $perk->fresh()->description);
    }
}
