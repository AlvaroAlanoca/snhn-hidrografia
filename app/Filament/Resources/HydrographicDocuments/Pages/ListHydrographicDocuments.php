<?php

namespace App\Filament\Resources\HydrographicDocuments\Pages;

use App\Filament\Resources\HydrographicDocuments\HydrographicDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHydrographicDocuments extends ListRecords
{
    protected static string $resource = HydrographicDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
