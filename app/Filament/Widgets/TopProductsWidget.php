<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Product;
use App\Models\ViewOnlyTableRecord;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TopProductsWidget extends BaseWidget
{
    protected static ?string $heading = 'Top products (30 days)';

    protected int|string|array $columnSpan = 'full';

    public function getTableRecords(): Collection|Paginator|CursorPaginator
    {
        $paidStatuses = collect([
            OrderStatus::Paid,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Delivered,
        ])->map->value->all();

        $records = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->select('order_items.product_name', 'order_items.product_sku')
            ->selectRaw('SUM(order_items.quantity) as total_qty')
            ->selectRaw('SUM(order_items.total) as total_revenue')
            ->whereIn('orders.status', $paidStatuses)
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->groupBy('order_items.product_name', 'order_items.product_sku')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return new Collection(
            $records
                ->map(fn (object $record) => ViewOnlyTableRecord::fromArray([
                    'row_key' => md5($record->product_name.$record->product_sku),
                    'product_name' => $record->product_name,
                    'product_sku' => $record->product_sku,
                    'total_qty' => $record->total_qty,
                    'total_revenue' => $record->total_revenue,
                ]))
                ->all()
        );
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Product::query()->whereRaw('1 = 0'))
            ->columns([
                Tables\Columns\TextColumn::make('product_name')
                    ->label('Product'),
                Tables\Columns\TextColumn::make('product_sku')
                    ->label('SKU'),
                Tables\Columns\TextColumn::make('total_qty')
                    ->label('Units sold'),
                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Revenue')
                    ->money('USD'),
            ])
            ->paginated(false)
            ->emptyStateHeading('No sales yet')
            ->emptyStateDescription('Top products will appear here once orders are placed.');
    }
}
