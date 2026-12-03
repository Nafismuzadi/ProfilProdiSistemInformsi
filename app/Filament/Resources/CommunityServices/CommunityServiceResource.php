<?php

namespace App\Filament\Resources\CommunityServices;

use App\Filament\Resources\CommunityServices\Pages\CreateCommunityService;
use App\Filament\Resources\CommunityServices\Pages\EditCommunityService;
use App\Filament\Resources\CommunityServices\Pages\ListCommunityServices;
use App\Filament\Resources\CommunityServices\Schemas\CommunityServiceForm;
use App\Filament\Resources\CommunityServices\Tables\CommunityServicesTable;
use App\Models\CommunityService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommunityServiceResource extends Resource
{
    protected static ?string $model = CommunityService::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $modelLabel = 'Pengabdian';

    protected static ?string $pluralModelLabel = 'Pengabdian';

    protected static ?string $recordTitleAttribute = 'judul';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Akademik';

    protected static ?int $navigationSort = 13;

    public static function form(Schema $schema): Schema
    {
        return CommunityServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommunityServicesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommunityServices::route('/'),
            'create' => CreateCommunityService::route('/create'),
            'edit' => EditCommunityService::route('/{record}/edit'),
        ];
    }
}
