<?php

namespace App\Filament\Resources\Certifications\Tables;

use App\Filament\Support\AcademicFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                AcademicFields::lecturerColumn(),
                TextColumn::make('nama')
                    ->label('Sertifikasi')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('penerbit')
                    ->label('Penerbit')
                    ->searchable()
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('nomor')
                    ->label('Nomor')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tahun')
                    ->sortable(),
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
            ->defaultSort('tahun', 'desc')
            ->stackedOnMobile();
    }
}
