<?php

namespace App\Filament\Resources\Education\Tables;

use App\Filament\Support\AcademicFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EducationTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                AcademicFields::lecturerColumn(),
                TextColumn::make('jenjang')
                    ->badge()
                    ->color('info'),
                TextColumn::make('institusi')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('jurusan')
                    ->searchable()
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('tahun_mulai')
                    ->label('Mulai'),
                TextColumn::make('tahun_selesai')
                    ->label('Selesai'),
                TextColumn::make('gelar')
                    ->badge()
                    ->color('gray')
                    ->hiddenFrom('md'),
            ])
            ->filters([
                AcademicFields::lecturerFilter(),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tahun_selesai', 'desc')
            ->stackedOnMobile();
    }
}
