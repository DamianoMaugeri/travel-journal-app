<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'stage_id',
        'title',
        'positive_description',
        'negative_description',
        'physical_effort',
        'economic_effort',
        'actual_expense',
        'image',
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'activity_tag');
    }
}
