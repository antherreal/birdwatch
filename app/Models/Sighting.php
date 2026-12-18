<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sighting extends Model
{
    protected $fillable = ['species', 'notes', 'lat', 'lng', 'photo_path'];
}
