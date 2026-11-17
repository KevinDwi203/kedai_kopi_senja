<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $table = 'menu';
    protected $guarded = ['id'];
    public $timestamps = false; 

    public function resep(): HasMany
    {
        return $this->hasMany(Resep::class, 'menu_id');
    }

    public function itemPesanan(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'menu_id');
    }
}
