<?php

namespace App\Filament\Resources\HydrographicDocuments\Pages;

use App\Filament\Resources\HydrographicDocuments\HydrographicDocumentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHydrographicDocument extends EditRecord
{
    protected static string $resource = HydrographicDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
