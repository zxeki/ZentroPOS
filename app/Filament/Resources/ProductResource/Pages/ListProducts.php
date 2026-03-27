<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\ProductResource\Widgets\LowStockProductsOverview; // ADDED: Import your widget

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    // ADDED: Method to define widgets for this page (at the bottom of the list)
    protected function getFooterWidgets(): array
    {
        return [
            LowStockProductsOverview::class, // Register your widget here
        ];
    }
}
