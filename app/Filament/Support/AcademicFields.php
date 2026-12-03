<?php

namespace App\Filament\Support;

use App\Models\Lecturer;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class AcademicFields
{
    public static function lecturerSelect(): Select
    {
        return Select::make('lecturer_id')
            ->label('Dosen')
            ->relationship('lecturer', 'nama')
            ->getOptionLabelFromRecordUsing(fn (Lecturer $record): string => $record->nama_lengkap)
            ->searchable()
            ->preload()
            ->required();
    }

    public static function year(string $name, string $label, bool $allowNextYear = false): TextInput
    {
        $currentYear = (int) date('Y');

        return TextInput::make($name)
            ->label($label)
            ->numeric()
            ->integer()
            ->minValue(1900)
            ->maxValue($allowNextYear ? $currentYear + 1 : $currentYear);
    }

    public static function lecturerColumn(): TextColumn
    {
        return TextColumn::make('lecturer.nama')
            ->label('Dosen')
            ->formatStateUsing(fn ($record): string => $record->lecturer?->nama_lengkap ?? '—')
            ->searchable()
            ->wrap();
    }

    public static function lecturerFilter(): SelectFilter
    {
        return SelectFilter::make('lecturer_id')
            ->label('Dosen')
            ->relationship('lecturer', 'nama')
            ->getOptionLabelFromRecordUsing(fn (Lecturer $record): string => $record->nama_lengkap)
            ->searchable()
            ->preload();
    }
}
