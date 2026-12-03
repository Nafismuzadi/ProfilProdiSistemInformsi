<?php

namespace App\Filament\Widgets;

use App\Models\Lecturer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestLecturers extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Dosen Terbaru')
            ->query(Lecturer::query()->latest()->limit(5))
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama')
                    ->formatStateUsing(fn (Lecturer $record): string => $record->nama_lengkap)
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('nidn')
                    ->label('NIDN')
                    ->fontFamily('mono')
                    ->hiddenFrom('md'),
                TextColumn::make('jabatan_fungsional')
                    ->label('Jabatan')
                    ->badge()
                    ->color('success'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ucfirst($state ?? '-'))
                    ->color(fn (?string $state): string => $state === 'aktif' ? 'success' : 'warning'),
                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->since()
                    ->hiddenFrom('md'),
            ])
            ->paginated(false);
    }
}
