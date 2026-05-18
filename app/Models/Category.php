<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // One to Many: Category punya banyak Product
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}