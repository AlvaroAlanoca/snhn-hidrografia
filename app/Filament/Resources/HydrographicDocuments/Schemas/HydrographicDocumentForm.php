<?php

namespace App\Filament\Resources\HydrographicDocuments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HydrographicDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información Técnica del Documento')
                ->columns(2)
                ->schema([
                    TextInput::make('codigo')
                        ->label('Código SNHN')
                        ->placeholder('Ej. CN-TIT-2026-001')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(50),

                    TextInput::make('titulo')
                        ->label('Título del documento / carta')
                        ->required()
                        ->maxLength(255),

                    Select::make('tipo_documento')
                        ->label('Tipo de documento')
                        ->options([
                            'carta_nautica' => 'Carta Náutica',
                            'mapa_batimetrico' => 'Mapa Batimétrico',
                            'boletin_hidrografico' => 'Boletín Hidrográfico',
                            'informe_tecnico' => 'Informe Técnico',
                            'fotografia_aerea' => 'Fotografía Aérea / Satelital',
                        ])
                        ->required(),

                    TextInput::make('cuenca')
                        ->label('Cuenca / Cuerpo de agua')
                        ->placeholder('Ej. Lago Titicaca, Cuenca Amazónica, Río Paraguay')
                        ->required()
                        ->maxLength(120),

                    DatePicker::make('fecha_emision')
                        ->label('Fecha de emisión')
                        ->required()
                        ->native(false),

                    Textarea::make('descripcion')
                        ->label('Descripción y palabras clave')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

            Section::make('Archivo Digital (PDF o Imagen)')
                ->schema([
                   FileUpload::make('file_path')
    ->label('Archivo registrado')
    ->disk('local')
    ->directory('snhn/documentos')
    ->visibility('private')
    ->storeFileNamesIn('file_original_name')
    ->acceptedFileTypes([
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp',
    ])
    ->maxSize(51200) // 50 MB en KB
    ->required()
    ->downloadable(false)
    ->openable(false)
    ->helperText('Formatos permitidos: PDF, JPG, PNG o WEBP (máximo 50 MB).'),
                ]),
        ]);
    }
}