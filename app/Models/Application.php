<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    public const STATUSES = [
        'new' => 'Baru',
        'reviewed' => 'Ditinjau',
        'interview' => 'Wawancara',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    public $timestamps = false;
    protected $primaryKey = 'application_id';

    protected $fillable = ['applicant_id', 'vacancy_id', 'applied_date', 'status'];

    protected function casts(): array
    {
        return [
            'applied_date' => 'date',
        ];
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class, 'applicant_id');
    }

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'vacancy_id');
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class, 'application_id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'application_id');
    }
}
