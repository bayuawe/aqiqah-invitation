<?php

namespace App\Filament\Resources\Gifts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Factories\Relationship;

class GiftForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('account_name')
                    ->required(),
                TextInput::make('account_number')
                    ->required(),
                Select::make('bank_id')
                    ->relationship('bank', 'name')
                    ->searchable()
                    ->preload()
            ]);
    }
}
