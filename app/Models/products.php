<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    //
    protected $fillable = [
    'name',
    'price',
    'stock',
    'category_id',
    'deskripsi'
];
}
