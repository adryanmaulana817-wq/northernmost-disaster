<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

// Di app/Models/Report.php
protected $fillable = [
    'user_id', 'title', 'disaster_type', 'location',
    'latitude', 'longitude', 'severity', 'casualties',
    'damage_info', 'description', 'photo_url', 'status', 'incident_date',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
