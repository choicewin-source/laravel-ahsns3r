<?php

namespace App\Filament\Admin\Resources\ProductEntryResource\Pages;

use App\Filament\Admin\Resources\ProductEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProductEntries extends ListRecords
{
    protected static string $resource = ProductEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
