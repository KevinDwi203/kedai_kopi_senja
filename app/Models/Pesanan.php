<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->hasMany(User::class, 'user_id');
    }
    public function itemPesanan(): HasMany
    {
        return $this->hasMany(ItemPesanan()::class, 'pesanan_id');
    }
}
