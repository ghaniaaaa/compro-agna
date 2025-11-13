<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'title', 'slug', 'content'];

    //membuat relasi di laravel pake orm bkn join

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'id');
    }
}
