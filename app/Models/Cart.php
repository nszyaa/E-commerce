<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    //Satu keranjang milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke item-item yang ada di dalam keranjang (One-to-Many).
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
