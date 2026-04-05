<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Laptop;

class LaptopStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalRevenue = Laptop::sum('price');
        return [
            Stat::make('Total Laptop', Laptop::count()),
            Stat::make('Total Stock', Laptop::sum('stock')),
            Stat::make('Total Revenue', 'IDR ' . number_format($totalRevenue, 0, ',', '.')),
        ];
    }
}
