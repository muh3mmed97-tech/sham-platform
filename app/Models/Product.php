<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * اسم الجدول المرتبط بالموديل في قاعدة البيانات
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * الحقول المسموح بتعبئتها جماعياً (Mass Assignable)
     * تم تضمين الـ user_id للفصل بين التجار والـ slug لحل مشكلة الرفع نهائياً
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'quantity',
        'category_id',
        'custom_cat',
        'user_id', // المعلم المسؤول عن الخصوصية والأمان
        'slug'     // المعلم المسؤول عن روابط المنتجات ومنع الشاشة الحمراء
    ];

    /**
     * العلاقة البرمجية: المنتج ينتمي إلى تاجر محدد (User)
     * لتمكين جلب بيانات متجر التاجر صاحب المنتج
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * العلاقة البرمجية: المنتج ينتمي إلى قسم محدد (Category)
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}