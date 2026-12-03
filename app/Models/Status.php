<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ApplicationStatusHistory;

class Status extends Model
{
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function status_history()
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    public $timestamps = false;
}
