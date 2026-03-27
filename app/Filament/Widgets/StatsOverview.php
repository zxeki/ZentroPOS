<?php
namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\UnitType;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $purchases = Transaction::sum('total');
        $payments = Payment::sum('amount');
        $dues = $purchases - $payments;
        $deposits = Deposit::sum('amount');

        return [
            Stat::make('Purchased', $this->formatCurrency($purchases)),
            Stat::make('Paid', $this->formatCurrency($payments)),
            Stat::make('Due', $this->formatCurrency($dues)),
            Stat::make('Deposited', $this->formatCurrency($deposits)),
        ];
    }

    /**
     * Format amount to Philippine Peso with comma separator
     */
    private function formatCurrency($amount): string
    {
        return '₱' . number_format($amount, 2);
    }
}
