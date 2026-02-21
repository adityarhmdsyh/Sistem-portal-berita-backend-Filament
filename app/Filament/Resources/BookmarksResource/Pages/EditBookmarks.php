<?php

namespace App\Filament\Resources\BookmarksResource\Pages;

use App\Filament\Resources\BookmarksResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookmarks extends EditRecord
{
    protected static string $resource = BookmarksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
