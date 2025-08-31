<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'trip_id',
        'day',
        'date',
        'mood_id',
        'description',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function mood()
    {
        return $this->belongsTo(Mood::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
