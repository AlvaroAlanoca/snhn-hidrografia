<?php

namespace App\Filament\Resources\HydrographicDocuments\Tables;

use App\Models\HydrographicDocument;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HydrographicDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->heading('Buscador de Documentación Hidrográfica')
            ->description('Filtra por código, título, cuenca, formato o fecha y previsualiza los archivos directamente.')
            ->defaultSort('fecha_emision', 'desc')
            ->searchPlaceholder('Buscar por código, título, cuenca o palabras clave...')
            ->columns([
                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->wrap()
                    ->limit(60),

                TextColumn::make('tipo_documento')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => str_replace('_', ' ', ucfirst($state))),

                TextColumn::make('cuenca')
                    ->label('Cuenca')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mime_type')
                    ->label('Formato')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'application/pdf' ? 'PDF' : 'IMAGEN')
                    ->color(fn (string $state): string => $state === 'application/pdf' ? 'danger' : 'success'),

                TextColumn::make('fecha_emision')
                    ->label('Emisión')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('uploader.name')
                    ->label('Subido por')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('tipo_documento')
                    ->label('Tipo de documento')
                    ->options([
                        'carta_nautica' => 'Carta Náutica',
                        'mapa_batimetrico' => 'Mapa Batimétrico',
                        'boletin_hidrografico' => 'Boletín Hidrográfico',
                        'informe_tecnico' => 'Informe Técnico',
                        'fotografia_aerea' => 'Fotografía Aérea',
                    ]),

                SelectFilter::make('formato')
                    ->label('Formato de archivo')
                    ->options([
                        'pdf' => 'Solo PDF',
                        'image' => 'Solo Imágenes',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'pdf' => $query->where('mime_type', 'application/pdf'),
                            'image' => $query->where('mime_type', 'like', 'image/%'),
                            default => $query,
                        };
                    }),

                Filter::make('fecha_emision')
                    ->label('Rango de fechas')
                    ->schema([
                        DatePicker::make('desde')->label('Desde'),
                        DatePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['desde'] ?? null, fn (Builder $q, $date) => $q->whereDate('fecha_emision', '>=', $date))
                            ->when($data['hasta'] ?? null, fn (Builder $q, $date) => $q->whereDate('fecha_emision', '<=', $date));
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->recordActions([
                Action::make('preview')
                    ->label('Visualizar')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->modalHeading(fn (HydrographicDocument $record): string => "{$record->codigo} — {$record->titulo}")
                    ->modalWidth('5xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar')
                    ->modalContent(fn (HydrographicDocument $record) => view(
                        'filament.modals.document-preview',
                        ['record' => $record]
                    )),

                Action::make('download')
                    ->label('Descargar')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->url(fn (HydrographicDocument $record): string => route('snhn.documents.download', $record)),

                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
