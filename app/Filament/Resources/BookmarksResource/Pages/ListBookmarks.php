<?php

namespace App\Filament\Resources\BookmarksResource\Pages;

use App\Filament\Resources\BookmarksResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookmarks extends ListRecords
{
    protected static string $resource = BookmarksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
