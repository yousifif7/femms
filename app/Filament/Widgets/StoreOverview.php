<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\LowStockService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $lowStockService = app(LowStockService::class);
        $lowStockCount = $lowStockService->count();
        $threshold = $lowStockService->threshold();

        $paidStatuses = [
            OrderStatus::Paid,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Delivered,
        ];

        $totalRevenue = (float) Order::query()
            ->whereIn('status', $paidStatuses)
            ->sum('total');

        $monthRevenue = (float) Order::query()
            ->whereIn('status', $paidStatuses)
            ->where('paid_at', '>=', now()->startOfMonth())
            ->sum('total');

        $monthOrders = Order::query()
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        return [
            Stat::make('Revenue', '$'.number_format($totalRevenue, 2))
                ->description('$'.number_format($monthRevenue, 2).' this month')
                ->color('success'),
            Stat::make('Orders', Order::count())
                ->description($monthOrders.' this month')
                ->color('primary'),
            Stat::make('Products', Product::count())
                ->description(Product::where('status', \App\Enums\ProductStatus::Published)->count().' published')
                ->color('info'),
            Stat::make('Low Stock', $lowStockCount)
                ->description("Under {$threshold} units")
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
            Stat::make('Customers', User::where('role', UserRole::Customer)->count())
                ->description('Registered accounts')
                ->color('gray'),
        ];
    }
}
