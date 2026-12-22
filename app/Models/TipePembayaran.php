<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipePembayaran extends Model
{
    protected $fillable = ['nama'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
