<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpdbSettingResource\Pages;
use App\Filament\Resources\PpdbSettingResource\RelationManagers;
use App\Models\PpdbSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PpdbSettingResource extends Resource
{
    protected static ?string $model = PpdbSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Submissions';
    protected static ?string $navigationLabel = 'PPDB Settings';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Settings')
                    ->description('Configure the main PPDB settings.')
                    ->schema([
                        Forms\Components\TextInput::make('ppdb_title')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'coming_soon' => 'Coming Soon',
                                'open' => 'Open',
                                'closed' => 'Closed',
                            ])
                            ->required(),
                        Forms\Components\DatePicker::make('start_date')
                            ->required(),
                        Forms\Components\DatePicker::make('end_date')
                            ->required()
                            ->after('start_date'),
                    ])->columns(2),

                Forms\Components\Section::make('Links and Documents')
                    ->description('Provide links and downloadable files.')
                    ->schema([
                        Forms\Components\TextInput::make('registration_link')
                            ->url()
                            ->nullable(),
                        Forms\Components\FileUpload::make('brochure_path')
                            ->directory('ppdb')
                            ->nullable(),
                    ]),

                Forms\Components\Section::make('Contact Persons')
                    ->description('Add contact persons for inquiries.')
                    ->schema([
                        Forms\Components\Repeater::make('contact_person')
                            ->schema([
                                Forms\Components\TextInput::make('name')->required(),
                                Forms\Components\TextInput::make('phone')->tel()->required(),
                            ])
                            ->columns(2)
                            ->addActionLabel('Add Contact Person'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table;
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
            'index' => Pages\ListPpdbSettings::route('/'),
            'edit' => Pages\EditPpdbSetting::route('/{record}/edit'),
        ];
    }
}
