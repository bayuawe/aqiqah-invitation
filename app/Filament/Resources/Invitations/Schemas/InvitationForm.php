<?php

namespace App\Filament\Resources\Invitations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class InvitationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                DatePicker::make('event_date')
                    ->required(),
                TimePicker::make('event_time')
                    ->required(),
                TextInput::make('location')
                    ->required(),
                Textarea::make('message')
                    ->columnSpanFull(),
            ]);
    }
}
