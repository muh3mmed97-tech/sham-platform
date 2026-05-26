<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id'];

    // علاقة الإعجاب بالمنتج لكي نستطيع عرض تفاصيل المنتج في قائمة الإعجابات
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}