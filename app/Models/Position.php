<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'position_id';

    protected $fillable = ['title', 'base_salary'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'position_id');
    }

    public function vacancies()
    {
        return $this->hasMany(JobVacancy::class, 'position_id');
    }
}
