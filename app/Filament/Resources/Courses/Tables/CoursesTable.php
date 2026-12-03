<?php

namespace App\Filament\Resources\Courses\Tables;

use App\Filament\Support\AcademicFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                AcademicFields::lecturerColumn(),
                TextColumn::make('kode')
                    ->label('Kode')
                    ->fontFamily('mono')
                    ->searchable(),
                TextColumn::make('nama')
                    ->label('Mata Kuliah')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('sks')
                    ->badge()
                    ->color('info'),
                TextColumn::make('semester')
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('tahun_ajaran')
                    ->label('Tahun Ajaran')
                    ->toggleable()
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
            ->defaultSort('nama')
            ->stackedOnMobile();
    }
}
