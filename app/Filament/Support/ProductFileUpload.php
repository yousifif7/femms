<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProductFileUpload
{
    public static function make(string $name): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk('product_public')
            ->visibility('public')
            ->fetchFileInformation(false)
            ->maxSize(10240)
            ->saveUploadedFileUsing(function (TemporaryUploadedFile $file): ?string {
                $filename = Str::ulid().'.'.$file->getClientOriginalExtension();

                return $file->storeAs('', $filename, 'product_public') ?: null;
            });
    }
}
