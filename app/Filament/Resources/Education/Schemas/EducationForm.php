<?php

namespace App\Filament\Resources\Education\Schemas;

use App\Filament\Support\AcademicFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class EducationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    Select::make('jenjang')
                        ->label('Jenjang')
                        ->options(['S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3'])
                        ->required(),
                    TextInput::make('institusi')
                        ->label('Institusi')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('jurusan')
                        ->label('Jurusan')
                        ->maxLength(255),
                    AcademicFields::year('tahun_mulai', 'Tahun Mulai'),
                    AcademicFields::year('tahun_selesai', 'Tahun Selesai')
                        ->gte('tahun_mulai')
                        ->validationMessages([
                            'gte' => 'Tahun selesai tidak boleh lebih kecil dari tahun mulai.',
                        ]),
                    TextInput::make('gelar')
                        ->label('Gelar')
                        ->maxLength(50),
                    TextInput::make('sort_order')
                        ->label('Urutan')
                        ->numeric()
                        ->integer()
                        ->minValue(0)
                        ->default(0),
                ]),
            ]);
    }
}
