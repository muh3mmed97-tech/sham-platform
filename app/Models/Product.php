<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'price', 'quantity', 'image', 'category_id'];

    /**
     * العلاقة مع موديل القسم
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}