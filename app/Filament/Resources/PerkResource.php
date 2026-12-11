<?php

namespace App\Filament\Resources;

use App\Models\Perk;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use UnitEnum;

class PerkResource extends AdminResource
{
    protected static ?string $model = Perk::class;

    protected static string|UnitEnum|null $navigationGroup = 'Game Data';

    protected static string $permission = 'manage-stats';

    protected static array $listColumns = ['name', 'type'];

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->maxLength(255)->unique(ignoreRecord: true)->required(),
            Select::make('type')->options([Perk::PASSIVE => 'Passive', Perk::ACTIVE => 'Active'])->required(),
            Textarea::make('description')->rows(5)->required()->columnSpanFull(),
            TextInput::make('icon')->maxLength(255)->helperText('File name in public/assets/perks, without .png')->required(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => PerkResource\Pages\ManagePerk::route('/')];
    }
}
