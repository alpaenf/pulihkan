<?php

namespace App\Filament\Resources\AffirmationResource\Pages;

use App\Filament\Resources\AffirmationResource;
use Filament\Resources\Pages\ListRecords;

class ListAffirmations extends ListRecords
{
    protected static string $resource = AffirmationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),
        ];
    }
}
