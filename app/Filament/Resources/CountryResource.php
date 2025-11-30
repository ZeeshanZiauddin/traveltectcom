<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CountryResource\Pages;
use App\Filament\Resources\CountryResource\RelationManagers;
use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Data Sets';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->label('Country Name')
                    ->placeholder('Enter country name'),
                TextInput::make('code')
                    ->required()
                    ->label('Country Code')
                    ->placeholder('Enter country code'),
                TextInput::make('continent')
                    ->required()
                    ->label('Continent')
                    ->placeholder('Enter continent name'),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Country Name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('code')
                    ->label('Country Code')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('continent')
                    ->label('Continent')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')->date(),
            ])
            ->filters([
                SelectFilter::make('continent')
                    ->label('Continent')
                    ->options([
                        'Africa' => 'Africa',
                        'Asia' => 'Asia',
                        'Europe' => 'Europe',
                        'North America' => 'North America',
                        'South America' => 'South America',
                        'Oceania' => 'Oceania',
                        'Antarctica' => 'Antarctica',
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
            'index' => Pages\ListCountries::route('/'),
            //'create' => Pages\CreateCountry::route('/create'),
            //'edit' => Pages\EditCountry::route('/{record}/edit'),
        ];
    }
}