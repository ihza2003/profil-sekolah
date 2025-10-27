<?php

namespace App\Filament\Resources\PengaturanWebsiteResource\Pages;

use Filament\Actions;
use App\Models\PengaturanWebsite;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\PengaturanWebsiteResource;

class ListPengaturanWebsites extends ListRecords
{
    protected static string $resource = PengaturanWebsiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->visible(fn() => PengaturanWebsite::count() < 1),
        ];
    }
}
