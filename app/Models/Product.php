<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * إلغاء الحماية بالكامل عن الجدول للسماح بحفظ كافة الحقول الجديدة فوراً
     */
    protected $guarded = [];

    /**
     * علاقة المنتج بالقسم (كل منتج ينتمي إلى قسم واحد)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * علاقة المنتج بالتعليقات (كل منتج له عدة تعليقات)
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}