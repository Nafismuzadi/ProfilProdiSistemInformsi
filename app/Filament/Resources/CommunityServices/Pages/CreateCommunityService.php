<?php

namespace App\Filament\Resources\CommunityServices\Pages;

use App\Filament\Resources\CommunityServices\CommunityServiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCommunityService extends CreateRecord
{
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected static string $resource = CommunityServiceResource::class;
}
