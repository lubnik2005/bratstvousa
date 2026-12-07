<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChurchStatistic extends Model
{
    protected $connection = 'd1';

    public $timestamps = false;

    protected $hidden = ['name', 'email', 'phone', 'leader'];

    protected $casts = ['numbers' => 'array', 'created_at' => 'datetime', 'candidates' => 'boolean', 'meeting_house' => 'boolean'];
    public function candidateCountLabel(): int|string
    {
        // Older forms recorded presence only; a yes does not mean exactly one.
        return $this->numbers['candidates'] ?? ($this->candidates ? 'Yes (count not recorded)' : 0);
    }
}
