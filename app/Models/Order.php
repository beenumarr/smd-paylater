<?php

namespace App\Models;

use App\Support\TeacherJsonStore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'user_id',
        'product_id',
        'total_amount',
        'status',
        'payment_date',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function getTeacherAttribute($value)
    {
        $teacherId = (int) ($this->attributes['teacher_id'] ?? 0);
        if ($teacherId <= 0) {
            return null;
        }

        return TeacherJsonStore::find($teacherId);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
