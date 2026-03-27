<x-filament::widget>
    <x-filament::card>
        <h2 class="text-xl font-bold mb-4">Stock Level Notifications</h2>

        @if($outOfStockProducts->isNotEmpty())
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-danger-600 dark:text-danger-400 mb-2">
                    <x-heroicon-o-exclamation-triangle class="h-5 w-5 inline-block mr-1" /> Out of Stock Products
                </h3>
                <ul class="list-disc list-inside text-sm">
                    @foreach($outOfStockProducts as $product)
                        <li class="text-danger-600 dark:text-danger-400">
                            <strong>{{ $product->name }}</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($lowStockProducts->isNotEmpty())
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-warning-600 dark:text-warning-400 mb-2">
                    <x-heroicon-o-bell-alert class="h-5 w-5 inline-block mr-1" /> Low Stock Products (≤ {{ $lowStockThreshold }} units)
                </h3>
                <ul class="list-disc list-inside text-sm">
                    @foreach($lowStockProducts as $product)
                        <li class="text-warning-600 dark:text-warning-400">
                            <strong>{{ $product->name }}</strong> ({{ $product->quantity }} left)
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($outOfStockProducts->isEmpty() && $lowStockProducts->isEmpty())
            <div class="text-center text-gray-500 dark:text-gray-400 py-4">
                <x-heroicon-o-check-circle class="h-6 w-6 inline-block mr-1 text-success-600" /> All products are sufficiently stocked!
            </div>
        @endif

    </x-filament::card>
</x-filament::widget>
