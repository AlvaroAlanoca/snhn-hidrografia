<?php

namespace App\Filament\Resources\HydrographicDocuments;

use App\Filament\Resources\HydrographicDocuments\Pages\CreateHydrographicDocument;
use App\Filament\Resources\HydrographicDocuments\Pages\EditHydrographicDocument;
use App\Filament\Resources\HydrographicDocuments\Pages\ListHydrographicDocuments;
use App\Filament\Resources\HydrographicDocuments\Schemas\HydrographicDocumentForm;
use App\Filament\Resources\HydrographicDocuments\Tables\HydrographicDocumentsTable;
use App\Models\HydrographicDocument;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HydrographicDocumentResource extends Resource
{
    protected static ?string $navigationLabel = 'Documentos Hidrográficos';

protected static ?string $modelLabel = 'Documento Hidrográfico';

protected static ?string $pluralModelLabel = 'Documentos Hidrográficos';

protected static ?int $navigationSort = 1;
    protected static ?string $model = HydrographicDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return HydrographicDocumentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HydrographicDocumentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHydrographicDocuments::route('/'),
            'create' => CreateHydrographicDocument::route('/create'),
            'edit' => EditHydrographicDocument::route('/{record}/edit'),
        ];
    }
}
