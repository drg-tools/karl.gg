<?php

namespace App\Filament\Resources\PerkResource\Pages;

use App\Filament\Resources\PerkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePerk extends ManageRecords
{
    protected static string $resource = PerkResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
