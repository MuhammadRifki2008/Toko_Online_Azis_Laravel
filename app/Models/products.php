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

    protected $guarded = [];

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
