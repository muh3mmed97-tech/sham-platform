<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositRequest extends Model
{
    use HasFactory;

    protected $table = 'deposit_requests';

    protected $fillable = ['user_id', 'amount', 'transaction_number', 'status'];

    // علاقة التبعية للمستخدم صاحب الطلب
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}