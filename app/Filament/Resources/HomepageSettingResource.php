<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomepageSettingResource\Pages;
use App\Filament\Resources\HomepageSettingResource\RelationManagers;
use App\Models\HomepageSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HomepageSettingResource extends Resource
{
    protected static ?string $model = HomepageSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Homepage';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Section')
                    ->description('Set the content for the main hero section on the homepage.')
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('hero_background')
                                ->label('Hero Image')
                                ->image()
                                ->directory('homepage')
                                ->required(),
                            Grid::make(1)->schema([
                                TextInput::make('hero_title')->required(),
                                TextInput::make('hero_subtitle')->required(),
                                TextInput::make('hero_cta_text')->label('Button Text')->required(),
                                TextInput::make('hero_cta_url')->label('Button Link')->required()->url(),
                            ]),
                        ]),
                    ]),

                Section::make('About Section')
                    ->description('Configure the brief introduction about the school.')
                    ->schema([
                        TextInput::make('about_section.title')->label('Title')->required(),
                        TextInput::make('about_section.subtitle')->label('Subtitle')->required(),
                        Textarea::make('about_section.description')->label('Description')->required()->rows(4),
                    ]),

                Section::make('Featured Programs')
                    ->description('Highlight the key programs offered by the school.')
                    ->schema([
                        TextInput::make('featured_programs.title')->label('Title')->required(),
                        TextInput::make('featured_programs.subtitle')->label('Subtitle')->required(),
                        Repeater::make('featured_programs.programs')
                            ->label('Programs')
                            ->schema([
                                TextInput::make('title')->required(),
                                Textarea::make('description')->required(),
                                TextInput::make('icon')->required()->helperText('Enter an icon name from Heroicons, e.g., `academic-cap`'),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->grid(3)
                            ->required(),
                    ]),

                Section::make('Testimonials')
                    ->description('Manage testimonials from students, parents, or alumni.')
                    ->schema([
                        TextInput::make('testimonials_section.title')->label('Title')->required(),
                        TextInput::make('testimonials_section.subtitle')->label('Subtitle')->required(),
                        Repeater::make('testimonials_section.items')
                            ->label('Testimonials')
                            ->schema([
                                FileUpload::make('photo')->image()->directory('testimonials')->required(),
                                TextInput::make('name')->required(),
                                TextInput::make('role')->required(),
                                Textarea::make('quote')->required(),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->grid(2)
                            ->required(),
                    ]),

                Section::make('Statistics Section')
                    ->description('Display key statistics about the school.')
                    ->schema([
                        TextInput::make('statistics_section.title')->label('Title')->required(),
                        TextInput::make('statistics_section.subtitle')->label('Subtitle')->required(),
                        Repeater::make('statistics_section.items')
                            ->label('Statistics')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('value')->required(),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->grid(4)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomepageSettings::route('/'),
            'edit' => Pages\EditHomepageSetting::route('/{record}/edit'),
        ];
    }
}
