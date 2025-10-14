<?php

namespace App\Filament\Resources\Invitations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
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
                SpatieMediaLibraryFileUpload::make('cover')
                    ->collection('cover')
                    ->image()
                    ->imageResizeMode('contain')
                    ->imageResizeTargetWidth('1200')
                    ->imageResizeTargetHeight('1200')
                    ->required(),
                SpatieMediaLibraryFileUpload::make('gallery')
                    ->collection('gallery')
                    ->multiple()
                    ->image()
                    ->imageResizeMode('contain')
                    ->imageResizeTargetWidth('800')
                    ->imageResizeTargetHeight('800'),
                DatePicker::make('event_date')
                    ->required(),
                TimePicker::make('event_time')
                    ->required(),
                TextInput::make('location')
                    ->required(),
                Textarea::make('google_maps_embed')
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('song')
                    ->collection('song')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp3'])
                    ->maxSize(5120) // 5MB
                    ->downloadable()
                    ->required(),
                Textarea::make('message')
                    ->columnSpanFull(),
                Textarea::make('thankyou_message')
                    ->columnSpanFull(),
            ]);
    }
}
