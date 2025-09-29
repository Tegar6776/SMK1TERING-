<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Filament\Resources\GalleryResource\RelationManagers;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->minLength(3)
                    ->maxLength(255)
                    ->placeholder('Enter gallery item title')
                    ->helperText('A descriptive title for this gallery item'),
                Forms\Components\Textarea::make('description')
                    ->rows(3)
                    ->maxLength(500)
                    ->placeholder('Enter a brief description')
                    ->helperText('Optional: Provide context about this gallery item')
                    ->columnSpanFull(),
                Forms\Components\Select::make('media_type')
                    ->label('Media Type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->live()
                    ->native(false),
                    
                Forms\Components\Select::make('video_type')
                    ->label('Video Source')
                    ->options([
                        'upload' => 'Upload Video File',
                        'youtube' => 'YouTube URL',
                    ])
                    ->default('upload')
                    ->required()
                    ->live()
                    ->native(false)
                    ->visible(fn (Forms\Get $get): bool => $get('media_type') === 'video'),
                    
                Forms\Components\TextInput::make('youtube_url')
                    ->label('YouTube Video URL')
                    ->placeholder('https://www.youtube.com/watch?v=...')
                    ->helperText('Enter the full YouTube video URL')
                    ->url()
                    ->required(fn (Forms\Get $get): bool => $get('media_type') === 'video' && $get('video_type') === 'youtube')
                    ->visible(fn (Forms\Get $get): bool => $get('media_type') === 'video' && $get('video_type') === 'youtube'),
                Forms\Components\FileUpload::make('media_path')
                    ->label('Media File')
                    ->image()
                    ->imageEditor()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('1280')
                    ->imageResizeTargetHeight('720')
                    ->directory('gallery/images')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/heic'])
                    ->helperText('Recommended size: 1280x720px or larger. Supports JPG, PNG, and WebP.')
                    ->maxSize(5120) // 5MB
                    ->required(fn (Forms\Get $get): bool => $get('media_type') === 'image'),
                Forms\Components\FileUpload::make('media_path')
                    ->label('Video File')
                    ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg'])
                    ->directory('gallery/videos')
                    ->helperText('Max size: 50MB. Supported formats: MP4, WebM, OGG.')
                    ->maxSize(51200) // 50MB
                    ->required(fn (Forms\Get $get): bool => $get('media_type') === 'video' && $get('video_type') === 'upload')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->uploadProgressIndicatorPosition('left')
                    ->panelAspectRatio('16:9')
                    ->panelLayout('compact')
                    ->disk('public')
                    ->enableOpen()
                    ->enableDownload()
                    ->visible(fn (Forms\Get $get): bool => $get('media_type') === 'video' && $get('video_type') === 'upload'),
                Forms\Components\FileUpload::make('thumbnail_path')
                    ->label('Video Thumbnail')
                    ->image()
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('1280')
                    ->imageResizeTargetHeight('720')
                    ->directory('gallery/thumbnails')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->helperText('Recommended: Upload a thumbnail for your video (1280x720px)')
                    ->maxSize(2048) // 2MB
                    ->visible(fn (Forms\Get $get): bool => $get('media_type') === 'video'),
                Forms\Components\Toggle::make('is_featured')
                    ->label('Featured')
                    ->default(false),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('media_path')
                    ->label('Preview')
                    ->circular(false)
                    ->visibility(fn ($record) => $record->media_type === 'image'),
                Tables\Columns\ImageColumn::make('thumbnail_path')
                    ->label('Preview')
                    ->circular(false)
                    ->visibility(fn ($record) => $record->media_type === 'video'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('media_type')
                    ->colors([
                        'primary' => 'image',
                        'warning' => 'video',
                    ]),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('media_type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                    ]),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Status'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->defaultSort('sort_order')
            ->searchable()
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('toggleFeatured')
                    ->icon('heroicon-o-star')
                    ->tooltip(fn (Gallery $record): string => $record->is_featured ? 'Remove from featured' : 'Mark as featured')
                    ->color(fn (Gallery $record): string => $record->is_featured ? 'warning' : 'gray')
                    ->action(function (Gallery $record): void {
                        $record->update(['is_featured' => !$record->is_featured]);
                    }),
                Tables\Actions\Action::make('toggleActive')
                    ->icon('heroicon-o-eye')
                    ->tooltip(fn (Gallery $record): string => $record->is_active ? 'Disable' : 'Enable')
                    ->color(fn (Gallery $record): string => $record->is_active ? 'success' : 'gray')
                    ->action(function (Gallery $record): void {
                        $record->update(['is_active' => !$record->is_active]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('toggleFeatured')
                        ->icon('heroicon-o-star')
                        ->label('Toggle Featured')
                        ->action(function ($records): void {
                            foreach ($records as $record) {
                                $record->update(['is_featured' => !$record->is_featured]);
                            }
                        }),
                    Tables\Actions\BulkAction::make('toggleActive')
                        ->icon('heroicon-o-eye')
                        ->label('Toggle Active')
                        ->action(function ($records): void {
                            foreach ($records as $record) {
                                $record->update(['is_active' => !$record->is_active]);
                            }
                        }),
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
