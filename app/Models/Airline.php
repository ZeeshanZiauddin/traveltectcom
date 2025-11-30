<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'logo', 'code', 'status', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}