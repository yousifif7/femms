<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected ?string $primaryImagePath = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $primary = $this->record->primaryImage();

        if ($primary) {
            $data['primary_image'] = [$primary->path];
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $newPath = $this->extractImagePath($data['primary_image'] ?? null);

        if ($newPath) {
            $existing = $this->record->primaryImage();

            if (! $existing || $existing->path !== $newPath) {
                $this->primaryImagePath = $newPath;
            }
        }

        unset($data['primary_image']);

        return $data;
    }

    protected function afterSave(): void
    {
        if (! $this->primaryImagePath) {
            return;
        }

        $this->record->images()->where('is_primary', true)->update(['is_primary' => false]);

        $existing = $this->record->images()->where('path', $this->primaryImagePath)->first();

        if ($existing) {
            $existing->update(['is_primary' => true]);
        } else {
            $this->record->images()->create([
                'path' => $this->primaryImagePath,
                'alt_text' => $this->record->name,
                'sort_order' => 0,
                'is_primary' => true,
            ]);
        }
    }

    protected function extractImagePath(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (is_array($value)) {
            $value = array_values($value)[0] ?? null;
        }

        return is_string($value) && $value !== '' ? $value : null;
    }
}
