<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'interview_id';

    protected $fillable = ['application_id', 'user_id', 'scheduled_at', 'location', 'notes', 'is_passed'];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'is_passed' => 'boolean',
        ];
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
