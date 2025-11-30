<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UmrahPackageResource\Pages;
use App\Filament\Resources\UmrahPackageResource\RelationManagers;
use App\Models\UmrahPackage;
use Filament\Forms;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;


class UmrahPackageResource extends Resource
{
    protected static ?string $model = UmrahPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    // STEP 1: Basic Info
                    Step::make('Basic Info')
                        ->schema([
                            Forms\Components\TextInput::make('short_title')
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(
                                    fn($state, callable $set) =>
                                    $set('slug', Str::slug($state))
                                ),
                            Forms\Components\TextInput::make('long_title')->required(),
                            Forms\Components\TextInput::make('slug')
                                ->required()
                                ->unique(UmrahPackage::class, 'slug', ignoreRecord: true),
                            Forms\Components\Select::make('city_id')
                                ->relationship('city', 'name')
                                ->searchable()
                                ->label('City')
                                ->required(),

                        ])->columns(2)->columnSpanFull(),

                    // STEP 2: Package Details
                    Step::make('Package Details')
                        ->schema([
                            Forms\Components\TextInput::make('price')
                                ->numeric()
                                ->prefix('$')
                                ->required(),
                            Forms\Components\TextInput::make('duration')
                                ->numeric()
                                ->suffix('days')
                                ->required(),
                            Forms\Components\Textarea::make('description')->rows(3),
                            Forms\Components\RichEditor::make('itinerary')
                                ->columnSpanFull()
                                ->label('Itinerary'),
                            Forms\Components\Select::make('status')
                                ->options([
                                    'active' => 'Active',
                                    'inactive' => 'Inactive'
                                ])
                                ->default('active'),
                        ])->columns(2)
                        ->columnSpanFull(),

                    // STEP 3: Includes Repeater
                    Step::make('Includes')
                        ->schema([
                            Forms\Components\Repeater::make('includes')
                                ->label('Includes')
                                ->schema([
                                    Forms\Components\TextInput::make('category')
                                        ->required()
                                        ->placeholder('e.g., Transport'),
                                    Forms\Components\TextInput::make('detail')
                                        ->required()
                                        ->placeholder('e.g., Airport Pickup'),
                                    Forms\Components\TextInput::make('cost')
                                        ->numeric()
                                        ->nullable()
                                        ->prefix('$'),
                                ])
                                ->columns(3)
                                ->columnSpanFull()
                                ->default([])
                                ->collapsible(),
                        ]),

                    // STEP 4: Hotels Repeater
                    Step::make('Hotels')
                        ->schema([
                            Forms\Components\Repeater::make('hotels')
                                ->label('Hotels')
                                ->schema([
                                    Forms\Components\TextInput::make('name')
                                        ->required()
                                        ->placeholder('e.g., Hilton Makkah'),
                                    Forms\Components\Select::make('rating')
                                        ->options([1 => '1★', 2 => '2★', 3 => '3★', 4 => '4★', 5 => '5★'])
                                        ->required()
                                        ->label('Rating'),
                                    Forms\Components\TextInput::make('distance')
                                        ->placeholder('e.g., 500m from Haram'),
                                    Forms\Components\TextInput::make('cost')
                                        ->numeric()
                                        ->nullable()
                                        ->prefix('$'),
                                ])
                                ->columns(4)
                                ->columnSpanFull()
                                ->default([])
                                ->collapsible(),
                        ]),
                ])

            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('short_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('long_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('city.name')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status'),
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
            'index' => Pages\ListUmrahPackages::route('/'),
            //'create' => Pages\CreateUmrahPackage::route('/create'),
            //'edit' => Pages\EditUmrahPackage::route('/{record}/edit'),
        ];
    }
}