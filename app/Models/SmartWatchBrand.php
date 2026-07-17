<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmartWatchBrand extends Model
{
    protected $fillable = ['name', 'slug', 'is_popular'];
}
