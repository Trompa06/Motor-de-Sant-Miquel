<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cultivo extends Model
{
    public $timestamps = false;

    protected $fillable = ['nombre'];
}
