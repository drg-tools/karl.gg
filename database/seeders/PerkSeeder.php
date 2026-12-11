<?php

namespace Database\Seeders;

use App\Models\Perk;
use Illuminate\Database\Seeder;

class PerkSeeder extends Seeder
{
    /**
     * Load the curated perk catalog, matching existing perks by name so ids and saved loadouts are kept.
     */
    public function run(): void
    {
        /** @var array{perks: list<array{name: string, type: string, description: string, icon: string}>} $catalog */
        $catalog = json_decode(file_get_contents(database_path('seeders/perks.json')), true, flags: JSON_THROW_ON_ERROR);

        foreach ($catalog['perks'] as $perk) {
            Perk::updateOrCreate(['name' => $perk['name']], [
                'type' => $perk['type'],
                'description' => $perk['description'],
                'icon' => $perk['icon'],
            ]);
        }
    }
}
