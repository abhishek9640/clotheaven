<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topcategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'image'];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function products()
    {
        return $this->hasManyThrough(Products::class, Category::class);
    }
}
