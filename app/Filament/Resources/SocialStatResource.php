<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialStatResource\Pages;
use App\Filament\Resources\SocialStatResource\RelationManagers;
use App\Models\SocialStat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SocialStatResource extends Resource
{
    protected static ?string $model = SocialStat::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('social_account_id')
    ->relationship('socialAccount', 'platform')
    ->required(),
                Forms\Components\DatePicker::make('date')
                    ->required(),
                Forms\Components\TextInput::make('followers')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('likes')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('comments')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('shares')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('reach')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('impressions')
                    ->numeric()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('socialAccount.platform')->label('Platform'),
                Tables\Columns\TextColumn::make('date'),
                Tables\Columns\TextColumn::make('followers'),
                Tables\Columns\TextColumn::make('likes'),
                Tables\Columns\TextColumn::make('comments'),
                Tables\Columns\TextColumn::make('shares'),
                Tables\Columns\TextColumn::make('reach'),
                Tables\Columns\TextColumn::make('impressions'),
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
            'index' => Pages\ListSocialStats::route('/'),
            'create' => Pages\CreateSocialStat::route('/create'),
            'edit' => Pages\EditSocialStat::route('/{record}/edit'),
        ];
    }
}
