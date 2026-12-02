<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Streak extends Model
{
    protected $table = 'streaks';

    protected $fillable = ['name', 'current', 'best', 'last_on'];

    protected $casts = ['last_on' => 'date'];
}
