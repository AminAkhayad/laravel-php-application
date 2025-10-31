<?php

namespace App\Filament\Resources\PlatformResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GamesRelationManager extends RelationManager
{
    protected static string $relationship = 'games';
    protected static ?string $title = 'Games';
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->required(),

                Forms\Components\FileUpload::make('img')
                    ->disk('public')
                    ->directory('img/games')
                    ->image()
                    ->label('Image')
                    ->nullable(),

                Forms\Components\Select::make('genre_id')
                    ->relationship('genre', 'name')
                    ->required(),

                Forms\Components\Textarea::make('big_description')
                    ->required(),

                Forms\Components\TextInput::make('release_date')
                    ->required(),

                Forms\Components\TextInput::make('rating')
                    ->required(),

                Forms\Components\TextInput::make('developer')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('GamesRelationManager')
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\ImageColumn::make('img')->width(50)->height(50),
                Tables\Columns\TextColumn::make('genre.name')->label('Genre'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
