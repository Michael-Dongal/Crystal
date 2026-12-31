<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // The table has created_at but no updated_at
    public const UPDATED_AT = null;

    protected $primaryKey = 'notification_id';

    protected $fillable = ['user_id', 'type', 'message', 'is_read'];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Every user is an admin, so each one gets a copy
    public static function sendToAdmins(string $type, string $message): void
    {
        foreach (User::all() as $user) {
            self::create(['user_id' => $user->user_id, 'type' => $type, 'message' => $message, 'is_read' => false]);
        }
    }
}
