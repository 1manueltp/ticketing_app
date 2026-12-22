<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeTiket extends Model
{
    protected $fillable = ['nama'];

    public function tikets(): HasMany
    {
        return $this->hasMany(Tiket::class);
    }
}
