<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'user_id', 'name', 'category', 'dosage',
        'stock', 'price', 'expiry_date', 'description',
    ];

    protected $casts = ['expiry_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
