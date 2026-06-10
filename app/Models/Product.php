<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
     use SoftDeletes;
     use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'status',
    ];

    protected $hidden = [
        'status' => 'stok tidak tersedia',
        'status' => 'stok tersedia',
    ];


    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];
}
