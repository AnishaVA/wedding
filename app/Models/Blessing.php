<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blessing extends Model
{
    protected $fillable = ['name', 'attendance', 'guests', 'message'];
}
