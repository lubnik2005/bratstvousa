<?php

namespace App\Policies;

use App\Models\ChurchStatistic;
use App\Models\User;

class ChurchStatisticPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view church_statistics');
    }

    public function view(User $user, ChurchStatistic $report): bool
    {
        return $this->viewAny($user);
    }
}
