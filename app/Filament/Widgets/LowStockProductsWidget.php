<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProductResource;
use App\Models\Product;
use App\Models\ViewOnlyTableRecord;
use App\Services\LowStockService;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class LowStockProductsWidget extends BaseWidget
{
    protected static ?string $heading = 'Low stock alert';

    protected int|string|array $columnSpan = 'full';

    public function getTableRecords(): Collection|Paginator|CursorPaginator
    {
        $records = app(LowStockService::class)->items()
            ->map(fn (array $item) => ViewOnlyTableRecord::fromArray([
                'row_key' => $item['type'].'-'.$item['sku'],
                ...$item,
            ]))
            ->all();

        return new Collection($records);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Product::query()->whereRaw('1 = 0'))
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->label('Item'),
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU'),
                Tables\Columns\TextColumn::make('type')
                    ->badge(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stock')
                    ->color('danger'),
                Tables\Columns\TextColumn::make('product_id')
                    ->label('')
                    ->formatStateUsing(fn () => 'Edit →')
                    ->url(fn ($record) => ProductResource::getUrl('edit', ['record' => $record->product_id]))
                    ->color('primary'),
            ])
            ->paginated(false)
            ->emptyStateHeading('All stock levels look good')
            ->emptyStateDescription('No published products or variants are below the threshold.');
    }
}
