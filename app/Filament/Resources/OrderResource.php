<?php

namespace App\Filament\Resources;

use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order management')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(collect(OrderStatus::cases())->mapWithKeys(
                                fn (OrderStatus $status) => [$status->value => $status->label()]
                            ))
                            ->required(),
                        Forms\Components\TextInput::make('tracking_number')
                            ->maxLength(255)
                            ->nullable()
                            ->required(fn (Get $get): bool => $get('status') === OrderStatus::Shipped->value)
                            ->helperText('Required when marking an order as shipped.'),
                        Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Order details')
                    ->schema([
                        Infolists\Components\TextEntry::make('order_number'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                            ->color(fn (OrderStatus $state) => $state->color()),
                        Infolists\Components\TextEntry::make('email'),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Customer account')
                            ->placeholder('Guest checkout'),
                        Infolists\Components\TextEntry::make('stripe_payment_id')
                            ->label('Stripe payment ID')
                            ->placeholder('—')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('tracking_number')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('paid_at')
                            ->dateTime()
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('shipped_at')
                            ->dateTime()
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->dateTime(),
                    ])
                    ->columns(2),
                Infolists\Components\Section::make('Totals')
                    ->schema([
                        Infolists\Components\TextEntry::make('subtotal')
                            ->money('USD'),
                        Infolists\Components\TextEntry::make('discount_amount')
                            ->label('Discount')
                            ->money('USD')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('coupon_code')
                            ->label('Coupon')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('shipping_amount')
                            ->label('Shipping')
                            ->money('USD'),
                        Infolists\Components\TextEntry::make('tax_amount')
                            ->label('Tax')
                            ->money('USD'),
                        Infolists\Components\TextEntry::make('total')
                            ->money('USD')
                            ->weight('bold'),
                    ])
                    ->columns(4),
                Infolists\Components\Section::make('Line items')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->schema([
                                Infolists\Components\TextEntry::make('product_name')
                                    ->label('Product'),
                                Infolists\Components\TextEntry::make('variant_name')
                                    ->label('Variant')
                                    ->placeholder('—'),
                                Infolists\Components\TextEntry::make('product_sku')
                                    ->label('SKU'),
                                Infolists\Components\TextEntry::make('quantity'),
                                Infolists\Components\TextEntry::make('unit_price')
                                    ->money('USD'),
                                Infolists\Components\TextEntry::make('total')
                                    ->money('USD'),
                            ])
                            ->columns(6),
                    ]),
                Infolists\Components\Section::make('Shipping address')
                    ->schema([
                        Infolists\Components\TextEntry::make('shipping_address')
                            ->label('')
                            ->state(fn (Order $record): string => static::formatAddress($record->shipping_address))
                            ->prose(),
                    ]),
                Infolists\Components\Section::make('Billing address')
                    ->schema([
                        Infolists\Components\TextEntry::make('billing_address')
                            ->label('')
                            ->state(fn (Order $record): string => static::formatAddress($record->billing_address))
                            ->prose(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                    ->color(fn (OrderStatus $state) => $state->color())
                    ->sortable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items'),
                Tables\Columns\TextColumn::make('tracking_number')
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('shipped_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(OrderStatus::cases())->mapWithKeys(
                        fn (OrderStatus $status) => [$status->value => $status->label()]
                    )),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    protected static function formatAddress(mixed $address): string
    {
        if (! is_array($address) || empty($address)) {
            return '—';
        }

        $lines = [
            trim(($address['first_name'] ?? '').' '.($address['last_name'] ?? '')),
            $address['line1'] ?? '',
        ];

        if (! empty($address['line2'])) {
            $lines[] = $address['line2'];
        }

        $cityLine = trim(
            ($address['city'] ?? '')
            .(! empty($address['state']) ? ', '.$address['state'] : '')
            .' '.($address['postal_code'] ?? '')
        );
        $lines[] = $cityLine;
        $lines[] = config('checkout.countries.'.$address['country'], $address['country'] ?? '');

        return collect($lines)->filter()->implode("\n");
    }
}
