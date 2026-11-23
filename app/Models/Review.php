<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['application_id', 'text'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
    public $timestamps = false;
}
