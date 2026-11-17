<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahan extends Model
{
    protected $table = 'bahan';
    protected $guarded = ['id'];
    public $timestamps = false; 

    public function resep(): HasMany
    {
        return $this->hasMany(Resep::class, 'bahan_id');
    }

    public function pembelianBahan(): HasMany
    {
        return $this->hasMany(PembelianBahan::class, 'bahan_id');
    }
}
