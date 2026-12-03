<?php

namespace App\Filament\Resources\Publications\Schemas;

use App\Filament\Support\AcademicFields;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    AcademicFields::year('tahun', 'Tahun'),
                    TextInput::make('judul')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('penulis')
                        ->label('Penulis')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('jurnal')
                        ->label('Jurnal / Prosiding')
                        ->maxLength(255),
                    Select::make('jenis')
                        ->label('Jenis')
                        ->options([
                            'Jurnal Nasional Terakreditasi' => 'Jurnal Nasional Terakreditasi',
                            'Jurnal Internasional' => 'Jurnal Internasional',
                            'Seminar Internasional' => 'Seminar Internasional',
                            'Seminar Nasional' => 'Seminar Nasional',
                            'Buku' => 'Buku',
                        ]),
                    Select::make('indeks')
                        ->label('Indeks')
                        ->options([
                            'Scopus' => 'Scopus',
                            'Sinta 1' => 'Sinta 1',
                            'Sinta 2' => 'Sinta 2',
                            'Sinta 3' => 'Sinta 3',
                            'Sinta 4' => 'Sinta 4',
                            'Garuda' => 'Garuda',
                            'Google Scholar' => 'Google Scholar',
                        ]),
                    TextInput::make('doi')
                        ->label('DOI')
                        ->maxLength(255)
                        ->regex('/^10\.\d{4,9}\/\S+$/')
                        ->scopedUnique(modifyQueryUsing: fn (Builder $query, Get $get) => $query->where('lecturer_id', $get('lecturer_id')))
                        ->validationMessages([
                            'regex' => 'Format DOI harus diawali 10.xxxx/, contoh 10.1234/abc.',
                            'unique' => 'DOI ini sudah tercatat untuk dosen tersebut.',
                        ]),
                    TextInput::make('url')
                        ->label('URL')
                        ->url()
                        ->maxLength(255)
                        ->columnSpanFull(),
                ]),
            ]);
    }
}
