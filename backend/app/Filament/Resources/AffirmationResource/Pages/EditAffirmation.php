<?php

namespace App\Filament\Resources\AffirmationResource\Pages;

use App\Filament\Resources\AffirmationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAffirmation extends EditRecord
{
    protected static string $resource = AffirmationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
