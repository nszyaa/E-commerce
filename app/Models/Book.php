<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Udah bener di sini
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory; // 2. WAJIB TAMBAHIN BARIS INI biar factory-nya aktif

    protected $fillable = [
        'title',
        'author',
        'price',
        'stock',
        'description',
        'image'
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
