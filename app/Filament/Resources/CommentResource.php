<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentResource\Pages;
use App\Filament\Resources\CommentResource\RelationManagers\ReportRelationManager;

use App\Filament\Resources\CommentResource\RelationManagers;
use App\Models\Comment;
use App\Filament\Resources\CommentResource\RelationManagers\RepliesRelationManager;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommentResource extends Resource
{
    protected static ?string $model = Comment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('report_count')
                    ->label('Jumlah Report')
                    ->content(fn($record) => $record->report()->count()),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('post_id')
                    ->relationship('post', 'title')
                    ->required()->nullable(),

                Forms\Components\Select::make('parent_id')
                    ->relationship(
                        'parent',
                        'content',
                        fn(Builder $query) => $query->whereNull('parent_id') // Pembatas Query
                    ),

                Forms\Components\Textarea::make('content')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_approved')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')

                    ->sortable(),
                Tables\Columns\TextColumn::make('post.title')

                    ->sortable(),
                Tables\Columns\TextColumn::make('content')

                    ->sortable(),
                Tables\Columns\TextColumn::make('parent.content')

                    ->sortable(),
                Tables\Columns\TextColumn::make('report_count')
                    ->alignCenter()
                    ->label('Total Reports')
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => $state > 0 ? 'danger' : 'gray'),

                Tables\Columns\IconColumn::make('is_approved')
                    ->alignCenter()
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('report')
            ->orderBy('report_count', 'desc'); // urutkan dari report terbanyak);
    }



    public static function getRelations(): array
    {
        return [
            ReportRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComments::route('/'),
            'create' => Pages\CreateComment::route('/create'),
            'edit' => Pages\EditComment::route('/{record}/edit'),
        ];
    }
}
