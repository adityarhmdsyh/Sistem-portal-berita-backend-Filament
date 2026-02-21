<?php

namespace App\Filament\Resources\BookmarksResource\Pages;

use App\Filament\Resources\BookmarksResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBookmarks extends CreateRecord
{
    protected static string $resource = BookmarksResource::class;
}
