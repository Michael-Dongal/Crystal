<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    protected $fillable = ['position_id', 'user_id', 'description', 'posted_date', 'closing_date', 'status'];

    protected function casts(): array
    {
        return ['posted_date' => 'date', 'closing_date' => 'date'];
    }

    // Vacancies that still accept applications
    public function scopeOpen($query)
    {
        return $query->where('status', 'open')
            ->where(fn ($q) => $q->whereNull('closing_date')
                ->orWhereDate('closing_date', '>=', today()));
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'vacancy_id');
    }
}
