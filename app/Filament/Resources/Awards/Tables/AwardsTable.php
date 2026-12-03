<?php

namespace App\Filament\Resources\Awards\Tables;

use App\Filament\Support\AcademicFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AwardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                AcademicFields::lecturerColumn(),
                TextColumn::make('nama')
                    ->label('Penghargaan')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('pemberi')
                    ->label('Pemberi')
                    ->searchable()
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('tingkat')
                    ->badge()
                    ->color('warning'),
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
