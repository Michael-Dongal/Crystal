<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'applicant_id';

    protected $fillable = ['full_name', 'email', 'phone', 'resume_path'];

    public function applications()
    {
        return $this->hasMany(Application::class, 'applicant_id');
    }
}
