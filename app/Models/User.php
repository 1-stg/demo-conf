<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use SoftDeletes;
    protected $fillable = ['login', 'password', 'fio', 'phone', 'email', 'role_id'];
    public $timestamps = false;

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            $user->applications()->delete();
        });

        static::restored(function (User $user) {
            $user->applications()->onlyTrashed()->restore();
        });
    }
}
