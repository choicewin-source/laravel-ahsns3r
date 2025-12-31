<?php

namespace App\Filament\Admin\Resources\ProductEntryResource\Pages;

use App\Filament\Admin\Resources\ProductEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProductEntry extends EditRecord
{
    protected static string $resource = ProductEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
