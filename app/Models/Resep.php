<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resep extends Model
{
    protected $table = 'resep';
    public $incrementing = false; //karena bukan auto-increment id tunggal
    public $timestamps = false;

    //menentukan primary key gabungan
    protected $primaryKey = ['menu_id', 'bahan_id'];
    protected $keyType = 'array'; //penanda key gabungan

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
