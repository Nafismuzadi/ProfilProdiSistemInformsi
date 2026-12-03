<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Filament\Support\AcademicFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    TextInput::make('kode')
                        ->label('Kode Mata Kuliah')
                        ->maxLength(20)
                        ->scopedUnique(modifyQueryUsing: fn (Builder $query, Get $get) => $query->where('lecturer_id', $get('lecturer_id')))
                        ->validationMessages([
                            'unique' => 'Kode mata kuliah ini sudah dipakai dosen tersebut.',
                        ]),
                    TextInput::make('nama')
                        ->label('Nama Mata Kuliah')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('sks')
                        ->label('SKS')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->maxValue(24)
                        ->default(3)
                        ->required(),
                    Select::make('semester')
                        ->label('Semester')
                        ->options([
                            'Ganjil' => 'Ganjil',
                            'Genap' => 'Genap',
                        ]),
                    TextInput::make('tahun_ajaran')
                        ->label('Tahun Ajaran')
                        ->placeholder('2025/2026')
                        ->maxLength(9)
                        ->regex('/^\d{4}\/\d{4}$/')
                        ->validationMessages([
                            'regex' => 'Format tahun ajaran: YYYY/YYYY, contoh 2025/2026.',
                        ]),
                ]),
            ]);
    }
}
