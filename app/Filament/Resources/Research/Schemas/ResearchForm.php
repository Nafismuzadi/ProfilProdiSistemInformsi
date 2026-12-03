<?php

namespace App\Filament\Resources\Research\Schemas;

use App\Filament\Support\AcademicFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ResearchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    AcademicFields::year('tahun', 'Tahun'),
                    TextInput::make('judul')
                        ->label('Judul Penelitian')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('skema')
                        ->label('Skema')
                        ->maxLength(255),
                    TextInput::make('sumber_dana')
                        ->label('Sumber Dana')
                        ->maxLength(255),
                    TextInput::make('jumlah_dana')
                        ->label('Jumlah Dana')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('Rp'),
                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'berjalan' => 'Berjalan',
                            'selesai' => 'Selesai',
                        ])
                        ->default('selesai')
                        ->required(),
                ]),
            ]);
    }
}
