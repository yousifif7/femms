<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource;
use App\Mail\OrderShippedMail;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    private ?OrderStatus $previousStatus = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->getRecord();
        $this->previousStatus = $record->status;
        $newStatus = OrderStatus::from($data['status']);

        if ($newStatus === OrderStatus::Shipped && ! $record->shipped_at) {
            $data['shipped_at'] = now();
        }

        if ($newStatus !== OrderStatus::Shipped && $record->shipped_at) {
            $data['shipped_at'] = null;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $order = $this->getRecord()->fresh(['items']);

        if ($this->previousStatus !== OrderStatus::Shipped && $order->status === OrderStatus::Shipped) {
            Mail::to($order->email)->queue(new OrderShippedMail($order));
        }
    }
}
