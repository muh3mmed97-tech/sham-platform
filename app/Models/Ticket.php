<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // الحقول المسموح بتعبئتها فورياً داخل منصة شام لمنع الاختراق
    protected $fillable = [
        'user_id',
        'subject',
        'department',
        'message',
        'reply',
        'status'
    ];

    /**
     * علاقة التذكرة بالمستخدم (كل تذكرة تنتمي لعميل محدد)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}