<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        return $this->hasMany(ItemPesananan::class, 'menu_id');
    }
}
