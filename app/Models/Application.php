<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ApplicationStatusHistory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    protected $fillable = ['room_id', 'conf_start', 'payment_id', 'status_id', 'user_id'];
    public $timestamps = false;
    use SoftDeletes;

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function status_history()
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    protected function casts(): array
    {
        return [
            'conf_start' => 'datetime',
        ];
    }
}
