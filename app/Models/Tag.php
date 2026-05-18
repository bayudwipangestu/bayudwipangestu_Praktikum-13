<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Many to Many: Tag bisa melekat ke banyak Product
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}