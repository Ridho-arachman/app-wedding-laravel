<?php

namespace App\Filament\Admin\Resources\Orders\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FittingRelationManager extends RelationManager
{
    protected static string $relationship = 'fitting';

    protected static ?string $recordTitleAttribute = 'id';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        DatePicker::make('fitting_date')
                            ->label('Tanggal Fitting')
                            ->required(),
                        TextInput::make('total_clothes')
                            ->label('Jumlah Pakaian')
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('size')
                            ->label('Ukuran Baju')
                            ->maxLength(50),
                        TextInput::make('color')
                            ->label('Pilihan Warna')
                            ->maxLength(50),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(2),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending'   => 'Menunggu',
                                'scheduled' => 'Dijadwalkan',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->required(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fitting_date')
                    ->label('Tanggal')
                    ->date('d M Y'),
                TextColumn::make('total_clothes')
                    ->label('Jumlah Pakaian'),
                TextColumn::make('size')
                    ->label('Ukuran'),
                TextColumn::make('color')
                    ->label('Warna'),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'info'    => 'scheduled',
                        'success' => 'completed',
                        'danger'  => 'cancelled',
                    ])
                    ->formatStateUsing(fn($state) => match ($state) {
                        'pending'   => 'Menunggu',
                        'scheduled' => 'Dijadwalkan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Menunggu',
                        'scheduled' => 'Dijadwalkan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}
