<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
    {
        use HasFactory;

        protected $fillable = [
            'name',
            'code',
            'contact_person',
            'contact_phone',
            'contact_email',
            'address',
            'notes',
        ];

        public function teachers()
        {
            return $this->hasMany(Teacher::class);
        }
    }
