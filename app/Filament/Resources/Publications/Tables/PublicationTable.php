<?php

namespace App\Filament\Resources\Publications\Tables;

use App\Filament\Support\AcademicFields;
use App\Models\Publication;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PublicationTable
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
                TextColumn::make('jurnal')
                    ->label('Jurnal')
                    ->searchable()
                    ->limit(40)
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('tahun')
                    ->sortable(),
                TextColumn::make('indeks')
                    ->badge()
                    ->color('success'),
                TextColumn::make('jenis')
                    ->badge()
                    ->color('info')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                AcademicFields::lecturerFilter(),
                SelectFilter::make('tahun')
                    ->options(fn (): array => Publication::query()
                        ->whereNotNull('tahun')
                        ->distinct()
                        ->orderByDesc('tahun')
                        ->pluck('tahun', 'tahun')
                        ->all()),
                SelectFilter::make('indeks')
                    ->options([
                        'Scopus' => 'Scopus',
                        'Sinta 1' => 'Sinta 1',
                        'Sinta 2' => 'Sinta 2',
                        'Sinta 3' => 'Sinta 3',
                        'Sinta 4' => 'Sinta 4',
                        'Garuda' => 'Garuda',
                    ]),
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
