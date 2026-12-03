<?php

namespace App\Filament\Resources\CommunityServices\Schemas;

use App\Filament\Support\AcademicFields;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CommunityServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    AcademicFields::year('tahun', 'Tahun'),
                    TextInput::make('judul')
                        ->label('Judul Pengabdian')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('lokasi')
                        ->label('Lokasi / Mitra')
                        ->maxLength(255),
                    TextInput::make('sumber_dana')
                        ->label('Sumber Dana')
                        ->maxLength(255),
                ]),
            ]);
    }
}
