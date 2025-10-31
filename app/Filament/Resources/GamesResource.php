<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GamesResource\Pages;
use App\Models\Game;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GamesResource extends Resource
{
    protected static ?string $model = Game::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Title'),
                
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->label('Description'),

                Forms\Components\FileUpload::make('img')
                    ->label('Image')
                    ->disk('public')    
                    ->directory('img/games')
                    ->rules(['image', 'max:2048']) 
                    ->image()
                    ->columnSpan(2), 
                    
                
                Forms\Components\Select::make('genre_id')
                    ->relationship('genre', 'name')
                    ->required()
                    ->label('Genre'),
                Forms\Components\Select::make('platforms')
                        ->multiple()
                        ->relationship('platforms', 'platform_name')
                        ->required()
                        ->label('Platforms'),
                Forms\Components\Textarea::make('big_description')
                ->label('Big Description')
                ->columnSpan(2)
                ->required(),
                Forms\Components\Select::make('developer_id')
                    ->relationship('developer', 'name') 
                    ->required()
                    ->label('Developer'),
                Forms\Components\TextInput::make('release_date')
                ->label('Release Date')
                ->required(),
                Forms\Components\TextInput::make('rating')
                ->label('Rating')
                ->required(),


            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50),

                Tables\Columns\ImageColumn::make('img')
                    ->label('Image')
                    ->width(100)
                    ->height(100),

                Tables\Columns\TextColumn::make('genre.name')
                    ->label('Genre'),
            ])
            ->filters([/* Add filters if needed */])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Add any relation managers if needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGames::route('/'),
            'create' => Pages\CreateGames::route('/create'),
            'edit' => Pages\EditGames::route('/{record}/edit'),
        ];
    }
}
