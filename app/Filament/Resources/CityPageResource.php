<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityPageResource\Pages;
use App\Filament\Resources\CityPageResource\RelationManagers;
use App\Models\City;
use App\Models\CityPage;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class CityPageResource extends Resource
{
    protected static ?string $model = CityPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    Wizard\Step::make('City & SEO')->schema([
                        Select::make('city_id')
                            ->label('City')
                            ->relationship('city', 'name')
                            ->searchable()
                            ->required()

                            ->reactive()
                            ->afterStateUpdated(fn($state, Set $set) => $set('slug', 'cheap-flights-to-' . Str::slug(City::find($state)?->name ?? ''))),

                        TextInput::make('slug')
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(150),

                        Fieldset::make('Meta')->schema([
                            TextInput::make('meta_title')->maxLength(255),
                            Textarea::make('meta_description')->rows(3)->maxLength(500),
                            TagsInput::make('meta_keywords')
                                ->label('Meta Keywords')
                                ->placeholder('Add a keyword')
                                ->helperText('Press Enter to add each keyword')
                                ->separator(',')
                                ->required(),
                        ]),
                    ])->columns(2),

                    Wizard\Step::make('Content')->schema([
                        TextInput::make('page_title')
                            ->label('Page Heading')
                            ->maxLength(255),
                        RichEditor::make('content')
                            ->label('Main Content')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'strike',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'link',
                                'h2',
                                'h3',
                                'codeBlock',
                                'undo',
                                'redo'
                            ])
                            ->fileAttachmentsDisk('public')
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->inline(false)
                            ->reactive()
                            ->afterStateUpdated(fn($state, Set $set) => $state ? $set('published_at', now()) : null),
                    ])->columns(1),

                    Wizard\Step::make('Places to Visit')->schema([
                        Repeater::make('places')
                            ->relationship()  // auto uses CityPage::places()
                            ->orderable('position')
                            ->defaultItems(0)
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(150),
                                FileUpload::make('image')
                                    ->image()
                                    ->visibility('public')
                                    ->directory('city/places')
                                    ->maxSize(2048),
                                FileUpload::make('thumbnail')
                                    ->image()
                                    ->directory('city/places/thumbs')
                                    ->previewable(true),
                                Textarea::make('details')->rows(3),
                            ])->columns(2)
                            ->collapsible()
                            ->addActionLabel('Add Place')
                            ->itemLabel(fn(array $state) => $state['title'] ?? 'Place'),
                    ]),

                    Wizard\Step::make('FAQs')->schema([
                        Repeater::make('faqs')
                            ->relationship()
                            ->orderable('position')
                            ->schema([
                                TextInput::make('question')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('answer')
                                    ->rows(3)
                                    ->required(),
                            ])
                            ->addActionLabel('Add FAQ')
                            ->itemLabel(fn(array $state) => $state['question'] ?? 'FAQ')
                            ->collapsible(),
                    ]),

                    Wizard\Step::make('Destinations')->schema([
                        Repeater::make('destinations')
                            ->relationship()
                            ->orderable('position')
                            ->schema([
                                Select::make('destination_city_id')
                                    ->label('Destination City')
                                    ->options(fn() => City::orderBy('name')->pluck('name', 'id'))
                                    ->searchable()
                                    ->required()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->reactive()
                                    ->rule(function (Get $get) {
                                        return function ($attribute, $value, $fail) use ($get) {
                                            $baseCity = $get('../../city_id');
                                            if ($value && $baseCity && (int) $value === (int) $baseCity) {
                                                $fail('Destination cannot be the same as base city.');
                                            }
                                        };
                                    }),

                                TextInput::make('min_price')
                                    ->numeric()
                                    ->minValue(0)
                                    ->afterStateUpdated(
                                        fn($state, Set $set, Get $get) =>
                                        ($max = $get('max_price')) && $state && $max && $state > $max
                                        ? $set('max_price', $state) : null
                                    ),

                                TextInput::make('max_price')
                                    ->numeric()
                                    ->minValue(0)
                                    ->rule(function (Get $get) {
                                        return function ($attribute, $value, $fail) use ($get) {
                                            $min = $get('min_price');
                                            if ($value !== null && $min !== null && $value < $min) {
                                                $fail('Max price must be >= min price.');
                                            }
                                        };
                                    }),
                            ])->columns(4)
                            ->addActionLabel('Add Destination')
                            ->itemLabel(function (array $state) {
                                return 'Route: ' . ($state['destination_city_id'] ?? 'Choose');
                            })
                            ->helperText('Add cities reachable from this city with indicative price range.'),
                    ]),
                ])
                    ->columnSpanFull()
                    ->skippable()
                    ->persistStepInQueryString()
                ,
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('city.name')->label('City')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('slug')->limit(30)->searchable(),
                Tables\Columns\IconColumn::make('is_published')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime('Y-m-d H:i'),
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
            'index' => Pages\ListCityPages::route('/'),
            //'create' => Pages\CreateCityPage::route('/create'),
            //'edit' => Pages\EditCityPage::route('/{record}/edit'),
        ];
    }
}