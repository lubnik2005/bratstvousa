<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChurchStatistic extends Model
{
    protected $connection = 'd1';

    public $timestamps = false;

    protected $hidden = ['name', 'email', 'phone', 'leader'];

    protected $casts = ['numbers' => 'array', 'created_at' => 'datetime', 'candidates' => 'boolean', 'meeting_house' => 'boolean'];
}
