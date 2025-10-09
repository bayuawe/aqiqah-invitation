<?php

namespace App\Filament\Resources\Invitations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class InvitationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('Cover')
                    ->collection('cover')
                    ->conversion('thumbnail')
                    ->square()
                    ->height(60),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Nama Anak')
                    ->searchable(),

                TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                TextColumn::make('event_time')
                    ->label('Waktu')
                    ->time()
                    ->sortable(),

                TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(30)
                    ->searchable(),

                TextColumn::make('media_count')
                    ->label('Gallery')
                    ->getStateUsing(fn ($record) => $record->getMedia('gallery')->count().' Foto'),

                TextColumn::make('song')
                    ->label('Lagu')
                    ->getStateUsing(function ($record) {
                        $song = $record->getFirstMedia('song');
                        if (!$song) return 'Belum ada lagu';
                        return $song->file_name;
                    })
                    ->description(fn ($record) => 
                        $record->getFirstMedia('song') 
                            ? 'Size: ' . number_format($record->getFirstMedia('song')->size / 1024, 2) . ' KB' 
                            : null
                    ),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
