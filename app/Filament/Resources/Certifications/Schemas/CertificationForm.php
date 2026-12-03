<?php

namespace App\Filament\Resources\Certifications\Schemas;

use App\Filament\Support\AcademicFields;
use App\Support\MediaDisk;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CertificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    AcademicFields::lecturerSelect(),
                    AcademicFields::year('tahun', 'Tahun'),
                    TextInput::make('nama')
                        ->label('Nama Sertifikasi')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('penerbit')
                        ->label('Penerbit')
                        ->maxLength(255),
                    TextInput::make('nomor')
                        ->label('Nomor Sertifikat')
                        ->maxLength(255),
                    FileUpload::make('file_path')
                        ->label('Berkas Sertifikat')
                        ->acceptedFileTypes(['application/pdf'])
                        ->disk(MediaDisk::name())
                        ->directory('certifications')
                        ->visibility('public')
                        ->maxSize(8192)
                        ->columnSpanFull(),
                ]),
            ]);
    }
}
