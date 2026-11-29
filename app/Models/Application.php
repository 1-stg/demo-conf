<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = ['room_id', 'conf_start', 'payment_id', 'status_id', 'user_id'];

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

    protected function casts(): array
    {
        return [
            'start_conf' => 'datetime',
        ];
    }
    public $timestamps = false;
}
