<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'user_id',
        'latitude',
        'longitude',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }
}
