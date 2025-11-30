<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FlightPackageResource\Pages;
use App\Filament\Resources\FlightPackageResource\RelationManagers;
use App\Models\FlightPackage;
use Filament\Forms;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class FlightPackageResource extends Resource
{
    protected static ?string $model = FlightPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    // STEP 1: Basic Info
                    Step::make('Basic Info')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(
                                    fn($state, callable $set) =>
                                    $set('slug', Str::slug($state))
                                ),
                            Forms\Components\TextInput::make('slug')
                                ->required()
                                ->unique(FlightPackage::class, 'slug', ignoreRecord: true),
                            Forms\Components\Textarea::make('short_description')->rows(2),
                            Forms\Components\Textarea::make('long_description')->rows(4),
                        ])->columns(2),

                    // STEP 2: Flight Details
                    Step::make('Flight Details')
                        ->schema([
                            Forms\Components\Select::make('origin_airport_id')
                                ->relationship('originAirport', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->label('Origin Airport'),

                            Forms\Components\Select::make('destination_airport_id')
                                ->relationship('destinationAirport', 'name')
                                ->searchable()
                                ->required()
                                ->preload()
                                ->label('Destination Airport'),

                            Forms\Components\Select::make('city_id')
                                ->relationship('city', 'name')
                                ->searchable()
                                ->label('City (Optional)')
                                ->nullable(),

                            Forms\Components\Select::make('airline_id')->placeholder('e.g., Qatar Airways')->relationship('airline', 'name'),
                            Forms\Components\TextInput::make('price')->numeric()->prefix('$'),
                            Forms\Components\TextInput::make('duration')->placeholder('e.g., 8h 30m'),
                            Forms\Components\TextInput::make('baggage')->placeholder('e.g., 30kg'),
                        ])->columns(2),

                    // STEP 3: Additional Info
                    Step::make('Additional Info')
                        ->schema([
                            Forms\Components\Select::make('ticket_type')
                                ->options(['one_way' => 'One Way', 'round_trip' => 'Round Trip'])
                                ->default('one_way'),
                            Forms\Components\DatePicker::make('validity')
                                ->label('Valid Until'),
                            Forms\Components\Select::make('status')
                                ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                                ->default('active'),
                        ])->columns(2),
                ])
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('airline.logo')->label('Airline')->width(150),
                Tables\Columns\TextColumn::make('title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('originAirport.name')->label('Origin'),
                Tables\Columns\TextColumn::make('destinationAirport.name')->label('Destination'),
                Tables\Columns\TextColumn::make('price')->money('USD')->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                    ]),
                Tables\Columns\TextColumn::make('validity')->date()->label('Valid Until'),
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
            'index' => Pages\ListFlightPackages::route('/'),
            // 'create' => Pages\CreateFlightPackage::route('/create'),
            //'edit' => Pages\EditFlightPackage::route('/{record}/edit'),
        ];
    }
}