<?php

namespace App\Filament\Resources\SiteTypes\Pages;

use App\Filament\Resources\SiteTypes\SiteTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSiteTypes extends ManageRecords
{
    protected static string $resource = SiteTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
