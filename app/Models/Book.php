<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Book extends Model
{
    protected $fillable=[
        'title',
        'author',
        'isbn',
        'published_year',
        'category_id'
    ];


public function Categorie(){
    return $this->belongsTo(Category::class);
}
}
