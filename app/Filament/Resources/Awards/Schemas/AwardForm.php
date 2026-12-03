<?php

namespace App\Filament\Resources\Awards\Schemas;

use App\Filament\Support\AcademicFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class AwardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    AcademicFields::year('tahun', 'Tahun'),
                    TextInput::make('nama')
                        ->label('Nama Penghargaan')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('pemberi')
                        ->label('Pemberi')
                        ->maxLength(255),
                    Select::make('tingkat')
                        ->label('Tingkat')
                        ->options([
                            'Fakultas' => 'Fakultas',
                            'Universitas' => 'Universitas',
                            'Nasional' => 'Nasional',
                            'Internasional' => 'Internasional',
                        ]),
                ]),
            ]);
    }
}
