<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // التعديل هنا بإضافة Eloquent

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = ['store_name', 'slug', 'owner_name', 'phone', 'is_active'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}