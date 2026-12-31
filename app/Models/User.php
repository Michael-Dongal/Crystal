<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

// Only admins have accounts; guests and applicants never log in
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $primaryKey = 'user_id';

    // The ERD has no "remember me" column
    protected $rememberTokenName = '';

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }
}
