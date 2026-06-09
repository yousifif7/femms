<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected ?string $primaryImagePath = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->primaryImagePath = $this->extractImagePath($data['primary_image'] ?? null);

        unset($data['primary_image']);

        return $data;
    }

    protected function afterCreate(): void
    {
        if (! $this->primaryImagePath) {
            $this->primaryImagePath = $this->extractImagePath($this->data['primary_image'] ?? null);
        }

        if ($this->primaryImagePath) {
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
