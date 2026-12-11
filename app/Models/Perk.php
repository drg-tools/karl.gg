<?php

namespace App\Models;

use Database\Factories\PerkFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A perk any class can equip. Karl.gg assumes every perk is at its highest rank.
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $description
 * @property string $icon
 */
class Perk extends Model
{
    /** @use HasFactory<PerkFactory> */
    use HasFactory;

    public const PASSIVE = 'passive';

    public const ACTIVE = 'active';

    /** How many perks of each type one loadout can equip, matching a fully unlocked dwarf. */
    public const SLOT_LIMITS = [self::PASSIVE => 3, self::ACTIVE => 2];

    protected $fillable = ['name', 'type', 'description', 'icon'];

    public function loadouts(): BelongsToMany
    {
        return $this->belongsToMany(Loadout::class, 'loadout_perk');
    }

    public function isActive(): bool
    {
        return $this->type === self::ACTIVE;
    }

    public function iconUrl(): string
    {
        return '/assets/perks/'.$this->icon.'.png';
    }
}
