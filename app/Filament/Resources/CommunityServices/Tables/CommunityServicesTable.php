<?php

namespace App\Filament\Resources\CommunityServices\Tables;

use App\Filament\Support\AcademicFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommunityServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                AcademicFields::lecturerColumn(),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(70)
                    ->wrap(),
                TextColumn::make('lokasi')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('tahun')
                    ->sortable(),
                TextColumn::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->toggleable(isToggledHiddenByDefault: true),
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
