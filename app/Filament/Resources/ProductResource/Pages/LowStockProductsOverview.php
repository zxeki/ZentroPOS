<?php

// CHANGE THIS NAMESPACE TO MATCH ITS NEW LOCATION
namespace App\Filament\Resources\ProductResource\Widgets;

use App\Models\Product;
use Filament\Widgets\Widget;

class LowStockProductsOverview extends Widget
{
    // This view path also needs to be updated because it's now a resource widget
    protected static string $view = 'filament.resources.product-resource.widgets.low-stock-products-overview';
    protected static ?int $sort = 2;
    protected int $lowStockThreshold = 10;

    public function getLowStockProducts()
    {
        return Product::where('quantity', '>', 0)
                       ->where('quantity', '<=', $this->lowStockThreshold)
                       ->orderBy('quantity')
                       ->orderBy('name')
                       ->get();
    }

    public function getOutOfStockProducts()
    {
        return Product::where('quantity', '=', 0)
                       ->orderBy('name')
                       ->get();
    }

    protected function getViewData(): array
    {
        return [
            'lowStockProducts' => $this->getLowStockProducts(),
            'outOfStockProducts' => $this->getOutOfStockProducts(),
            'lowStockThreshold' => $this->lowStockThreshold,
        ];
    }
}
