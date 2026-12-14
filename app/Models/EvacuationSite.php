<?php

// Di app/Models/EvacuationSite.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvacuationSite extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'latitude', 'longitude', 'capacity', 'status'];
}
