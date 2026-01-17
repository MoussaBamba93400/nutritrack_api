<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class HealthProfile extends Model
{
   
    protected $fillable = [
        'user_id',
        'age',
        'height_cm',
        'weight_kg',
        'nationality',
        'gender',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}