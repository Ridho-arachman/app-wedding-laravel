<?php

namespace App\Filament\Admin\Resources\Fittings;

use App\Filament\Admin\Resources\Fittings\Pages\CreateFitting;
use App\Filament\Admin\Resources\Fittings\Pages\EditFitting;
use App\Filament\Admin\Resources\Fittings\Pages\ListFittings;
use App\Filament\Admin\Resources\Fittings\Schemas\FittingForm;
use App\Filament\Admin\Resources\Fittings\Tables\FittingsTable;
use App\Models\Fitting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FittingResource extends Resource
{
    protected static ?string $model = Fitting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FittingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FittingsTable::configure($table);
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
            'index' => ListFittings::route('/'),
            'create' => CreateFitting::route('/create'),
            'edit' => EditFitting::route('/{record}/edit'),
        ];
    }
}
