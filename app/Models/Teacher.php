<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'external_id',
        'school_id',
        'name',
        'staff_id',
        'phone',
        'email',
        'notes',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
