<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolProfileResource\Pages;
use App\Filament\Resources\SchoolProfileResource\RelationManagers;
use App\Models\SchoolProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table as FilamentTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SchoolProfileResource extends Resource
{
    protected static ?string $model = SchoolProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'School Profile';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('School Information')
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('npsn')->label('NPSN'),
                        Textarea::make('address')->required(),
                        TextInput::make('phone')->tel(),
                        TextInput::make('email')->email(),
                        TextInput::make('website')->url(),
                    ])->columns(2),

                Section::make('Headmaster Details')
                    ->schema([
                        FileUpload::make('headmaster_image')
                            ->image()
                            ->directory('school-profile'),
                        TextInput::make('headmaster_name')->required(),
                        RichEditor::make('headmaster_welcome')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('School Profile Content')
                    ->schema([
                        RichEditor::make('history')->required(),
                        Textarea::make('vision')->required()->rows(4),
                        RichEditor::make('mission')->required(),
                    ]),

                Section::make('Additional Information')
                    ->schema([
                        FileUpload::make('organization_image')
                            ->label('Organizational Structure Image')
                            ->image()
                            ->directory('school-profile'),
                        TextInput::make('accreditation'),
                    ])->columns(2),
            ]);
    }

    public static function table(FilamentTable $table): FilamentTable
    {
        return $table;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchoolProfiles::route('/'),
            'edit' => Pages\EditSchoolProfile::route('/{record}/edit'),
        ];
    }
}
