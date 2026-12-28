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

    protected $fillable = ['applicant_id', 'vacancy_id', 'applied_date', 'status'];

    protected function casts(): array
    {
        return ['applied_date' => 'date'];
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'vacancy_id');
    }
}
