<?php

namespace App\Filament\Resources\Banks\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BankForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                SpatieMediaLibraryFileUpload::make('banks')
                    ->collection('banks')
                    ->conversion('preview')
                    ->imageEditor()
                    ->panelLayout('integrated')
                    ->maxFiles(1)
                    ->label('Logo Bank')
            ]);
    }
}
