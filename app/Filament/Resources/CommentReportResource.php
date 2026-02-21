<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentReportResource\Pages;
use App\Filament\Resources\CommentReportResource\RelationManagers;
use App\Models\Comment_report;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommentReportResource extends Resource
{
    protected static ?string $model = Comment_report::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Comment Report';
    
    protected static ?string $navigationGroup = 'Metadata';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('comment_id')
                    ->relationship('comment', 'content')
                    ->required(),
                Forms\Components\Radio::make('category')->options([
                    'Hate Speech' => 'Ujaran Kebencian',
                    'Provokasi' => 'Provokasi',
                    'Mengandung Iklan' => 'Mengandung Iklan',
                    'Bahasa Kasar' => 'Kata-kata Kasar',
                    'Hoaks' => 'Hoaks/Penipuan',
                    'Di Luar Topik' => 'Di luar topik',
                ])
                    ->required(),
                Forms\Components\Textarea::make('reason')

                    ->required(),



            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name'),


                
                Tables\Columns\TextColumn::make('comment.content'),
                Tables\Columns\TextColumn::make('reason'),
                Tables\Columns\TextColumn::make('category')
                ->sortable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Hate Speech' => 'gray',
                        'Provokasi' => 'warning',
                        'Mengandung Iklan' => 'success',
                        'Bahasa Kasar' => 'danger',
                        'Hoaks' => 'danger',
                        'Di Luar Topik' => 'danger',
                    })
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCommentReports::route('/'),
            'create' => Pages\CreateCommentReport::route('/create'),
            'edit' => Pages\EditCommentReport::route('/{record}/edit'),
        ];
    }
}
