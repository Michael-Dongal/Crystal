<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public const STATUSES = ['active' => 'Aktif', 'inactive' => 'Tidak aktif'];

    public $timestamps = false;
    protected $primaryKey = 'employee_id';

    protected $fillable = ['position_id', 'application_id', 'full_name', 'email', 'phone', 'photo_url', 'hire_date', 'salary', 'status'];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
        ];
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }
}
