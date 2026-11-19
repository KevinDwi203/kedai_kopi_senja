<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resep extends Model
{
    protected $table = 'resep';
    public $incrementing = false; // Karena menggunakan primary key komposit (bukan auto-increment tunggal)
    public $timestamps = false;

    // Menentukan primary key gabungan (menu_id + bahan_id)
    protected $primaryKey = ['menu_id', 'bahan_id'];
    protected $keyType = 'array';

    protected $guarded = [];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(Bahan::class, 'bahan_id');
    }
}
