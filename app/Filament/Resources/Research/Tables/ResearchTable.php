<?php

namespace App\Filament\Resources\Research\Tables;

use App\Filament\Support\AcademicFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ResearchTable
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
                TextColumn::make('skema')
                    ->badge()
                    ->color('info')
                    ->toggleable()
                    ->hiddenFrom('md'),
                TextColumn::make('tahun')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ucfirst($state ?? '-'))
                    ->color(fn (?string $state): string => $state === 'selesai' ? 'success' : 'warning'),
                TextColumn::make('jumlah_dana')
                    ->label('Dana')
                    ->money('IDR', divideBy: 1)
                    ->toggleable()
                    ->hiddenFrom('md'),
            ])
            ->filters([
                AcademicFields::lecturerFilter(),
                SelectFilter::make('status')
                    ->options([
                        'berjalan' => 'Berjalan',
                        'selesai' => 'Selesai',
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
