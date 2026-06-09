<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewOnlyTableRecord extends Model
{
    protected $guarded = [];

    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'row_key';

    protected $keyType = 'string';

    public function getTable(): string
    {
        return '';
    }

    public static function fromArray(array $attributes): static
    {
        if (! isset($attributes['row_key'])) {
            $attributes['row_key'] = md5(json_encode($attributes));
        }

        return new static($attributes);
    }
}
