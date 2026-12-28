<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public const STATUSES = ['active' => 'Aktif', 'inactive' => 'Tidak aktif'];

    protected $fillable = [
        'position_id', 'full_name', 'email', 'phone',
        'photo_url', 'hire_date', 'salary', 'status',
    ];

    protected function casts(): array
    {
        return ['hire_date' => 'date'];
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
