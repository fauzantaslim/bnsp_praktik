<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    protected $table = 'items';

    protected $fillable = [
        'item_code',
        'item_name',
        'category',
        'stock',
        'price'
    ];
}
