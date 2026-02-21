<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LikeResource\Pages;
use App\Models\Like;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class LikeResource extends Resource
{
    protected static ?string $model = Like::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
    // 1. Siapa yang Melakukan Like (Aman)
     Forms\Components\Select::make('user_id')

                ->relationship('user','name')

                    ->required(),
        
    // 2. Tipe Konten yang di-Like (HARUS LIVE!)
    Forms\Components\Select::make('likeable_type')
        ->label('Tipe Konten')
        ->options([
            Post::class => 'Berita', // Menggunakan FQCN sebagai nilai
           Comment::class => 'Komentar',
        ])
        ->required()
        ->live() // KRUSIAL: Membuat field ini reaktif
        ->afterStateUpdated(fn (Forms\Set $set) => $set('likeable_id', null)), // Reset ID saat tipe berubah

    // 3. Konten Target (DYNAMIC SELECT)
    Forms\Components\Select::make('likeable_id')
        ->label('Target Konten')
        ->required()
        ->options(function (Forms\Get $get) {
            $type = $get('likeable_type');
            
            // Jika tipe belum dipilih, kembalikan array kosong
            if (!$type) {
                return [];
            }
            
            // Tentukan Model yang akan ditarik
            $model = match ($type) {
                Post::class => Post::class,
                Comment::class => Comment::class,
                default => null,
            };

            if (!$model) {
                return [];
            }

            // Tentukan kolom yang akan ditampilkan di dropdown
            $displayColumn = ($model === Post::class) ? 'title' : 'content';
            
            // Pluck data dari Model yang sudah difilter
            return $model::all()->pluck($displayColumn, 'id')->mapWithKeys(function ($value, $key) use ($model) {
                // Formatting agar isi komentar tidak terlalu panjang
                $displayValue = ($model === Comment::class) ? 'ID ' . $key . ': ' . Str::limit($value, 50) : $value;
                return [$key => $displayValue];
            })->toArray();
        })
        ->searchable()
        ->preload() // Memuat semua opsi (hati-hati jika data terlalu banyak)
        ->visible(fn (Forms\Get $get) => (bool) $get('likeable_type')), // Hanya tampil jika tipe dipilih
]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. USER: Siapa yang Melakukan Like
                Tables\Columns\TextColumn::make('user.name') // <-- Tampilkan Nama User
                    ->label('User Pelaku')
                    ->searchable()
                    ->sortable(),
                    
                // 2. TIPE: Post atau Comment
                Tables\Columns\TextColumn::make('likeable_type')
                    ->label('Tipe Konten')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Post::class => 'Artikel Berita',
                        Comment::class => 'Komentar',
                        default => Str::afterLast($state, '\\'),
                    })
                    ->badge(), // Tampilkan sebagai badge agar lebih visual

                // 3. TARGET: Menampilkan Judul Post atau Isi Komentar
                Tables\Columns\TextColumn::make('likeable_id')
                    ->label('Target Konten')
                    ->description(function (Like $record): string {
                        // Gunakan relasi likeable() untuk mendapatkan objek target
                        $target = $record->likeable; 
                        
                        if (!$target) return 'Target Dihapus';
                        
                        // Jika Post, tampilkan Judul
                        if ($target instanceof Post) {
                            return Str::limit($target->title, 50);
                        }
                        // Jika Comment, tampilkan Isi Komentar
                        if ($target instanceof Comment) {
                            // Mengganti 'content' dengan 'comment' jika kamu menggunakan comment
                            return 'Komentar: ' . Str::limit($target->content ?? $target->comment ?? 'Tidak Ada Konten', 50); 
                        }
                        return 'Konten ID: ' . $target->id;
                    })
                    ->url(fn (Like $record) => $record->likeable ? 
                        // Link ke Resource yang sesuai
                        Str::lower(class_basename($record->likeable_type)) === 'post' 
                            ? PostResource::getUrl('edit', ['record' => $record->likeable_id])
                            : null // Komentar tidak punya resource langsung
                        : null)
                    ->sortable(query: function (Builder $query, string $direction) {
                        // Tidak bisa sort pada kolom polymorphic, kita sort berdasarkan ID nya saja
                        $query->orderBy('likeable_id', $direction);
                    }),
                    
                // 4. Waktu
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Like')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('likeable_type')
                    ->label('Filter Tipe')
                    ->options([
                        Post::class => 'Artikel Berita',
                        Comment::class => 'Komentar',
                    ]),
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
            'index' => Pages\ListLikes::route('/'),
            'create' => Pages\CreateLike::route('/create'),
            'edit' => Pages\EditLike::route('/{record}/edit'),
        ];
    }
}
