<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caseta extends Model
{
    public $timestamps = false;

    protected $fillable = ['nombre', 'pausada'];
}
