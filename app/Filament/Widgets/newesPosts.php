<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class newesPosts extends BaseWidget
{


    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 2;
    
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Post::orderBy('created_at', 'desc')->limit(10),
            )
            ->columns([
                Tables\Columns\TextColumn::make('no')->label('No')->rowIndex(),
                Tables\Columns\ImageColumn::make('feature_image')->label('Gambar')->circular(),
            Tables\Columns\TextColumn::make('title')->label('Berita')->searchable(),
            Tables\Columns\TextColumn::make('views_count')->label('Dilihat')->searchable(),

            Tables\Columns\TextColumn::make('user.name')->label('Author'),
            
            Tables\Columns\TextColumn::make('category.name')->label('kategori'),
            Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'pending' => 'warning',
                        'publish' => 'success',
                    }),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Dibuat')
                ->since(),
            ]);
    }
}
