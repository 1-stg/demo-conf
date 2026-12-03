<?php

namespace App\Models;

use App\Models\Application;
use App\Models\Status;
use Illuminate\Database\Eloquent\Model;

class ApplicationStatusHistory extends Model
{
    protected $table = 'application_status_history';
    public $timestamps = false;
    protected $fillable = ['application_id', 'status_id', 'created_at'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
