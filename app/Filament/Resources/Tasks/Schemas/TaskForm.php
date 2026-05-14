<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Task')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),

                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'design' => 'Design',
                        'education' => 'Education',
                        'social' => 'Social',
                        'technology' => 'Technology',
                    ])
                    ->required(),

                TextInput::make('location')
                    ->label('Lokasi')
                    ->required()
                    ->maxLength(255),

                TextInput::make('reward')
                    ->label('Reward')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'open' => 'Open',
                        'ongoing' => 'Ongoing',
                        'closed' => 'Closed',
                    ])
                    ->default('open')
                    ->required(),

                DatePicker::make('deadline')
                    ->label('Deadline')
                    ->required(),
            ]);
    }
}