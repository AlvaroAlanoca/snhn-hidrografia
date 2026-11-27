<?php
namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Datos del Usuario')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nombre completo')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('Correo institucional')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    TextInput::make('cargo')
                        ->label('Cargo / Unidad')
                        ->maxLength(120),

                    Select::make('role')
                        ->label('Rol del sistema')
                        ->options([
                            'admin' => 'Administrador',
                            'operador' => 'Operador (Carga y Edición)',
                            'consultor' => 'Consultor (Solo Búsqueda y Vista)',
                        ])
                        ->required()
                        ->default('consultor'),

                    TextInput::make('password')
                        ->label('Contraseña')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->minLength(8),

                    Toggle::make('is_active')
                        ->label('Cuenta activa')
                        ->default(true)
                        ->inline(false),
                ]),
        ]);
    }
}