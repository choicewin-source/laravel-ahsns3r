<?php

namespace App\Filament\Admin\Resources\ProductEntryResource\Pages;

use App\Filament\Admin\Resources\ProductEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProductEntry extends CreateRecord
{
    protected static string $resource = ProductEntryResource::class;
}
