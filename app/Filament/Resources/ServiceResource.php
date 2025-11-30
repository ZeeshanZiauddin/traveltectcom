<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([

                    // Step 1 — Basic Titles
                    Forms\Components\Wizard\Step::make('Basic Info')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->reactive() // important for live slug generation
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $set('slug', Str::slug($state)); // generate slug live
                                }),

                            Forms\Components\TextInput::make('long_title')
                                ->label('Long Title')
                                ->maxLength(255),


                            Forms\Components\TextInput::make('slug')
                                ->helperText('Leave blank to auto-generate.')
                                ->disabled()
                                ->maxLength(255)
                        ])
                        ->icon('heroicon-o-information-circle'),

                    // Step 2 — Content
                    Forms\Components\Wizard\Step::make('Content')
                        ->schema([
                            Forms\Components\Textarea::make('excerpt')
                                ->label('Short Summary / Excerpt')
                                ->rows(3)
                                ->maxLength(5000),

                            Forms\Components\RichEditor::make('description')
                                ->label('Full Description'),
                        ])
                        ->icon('heroicon-o-document-text'),

                    // Step 3 — Media
                    Forms\Components\Wizard\Step::make('Media & Icon')
                        ->schema([
                            Forms\Components\TextInput::make('icon')
                                ->placeholder('e.g., heroicon-o-plane')
                                ->maxLength(255),

                            Forms\Components\FileUpload::make('image')
                                ->label('Main Image')
                                ->image()
                                ->directory('services/images')
                                ->maxSize(4096)
                                ->imageEditor()
                                ->disk('public')

                        ])
                        ->icon('heroicon-o-photo'),

                    // Step 4 — Settings
                    Forms\Components\Wizard\Step::make('Settings')
                        ->schema([
                            Forms\Components\Toggle::make('is_active')
                                ->label('Active')
                                ->default(true),
                        ])
                        ->icon('heroicon-o-cog-6-tooth'),

                ])
                    ->columnSpanFull() // Make wizard full width
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('small_title')
                    ->label('Short Title')
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug'),

                Tables\Columns\BooleanColumn::make('is_active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y'),
            ])
            ->filters([
                Tables\Filters\Filter::make('active')
                    ->query(fn($query) => $query->where('is_active', true)),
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
            'index' => Pages\ListServices::route('/'),
            // 'create' => Pages\CreateService::route('/create'),
            //'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}