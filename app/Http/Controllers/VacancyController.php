<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\Position;
use Illuminate\Http\Request;

class VacancyController extends CrudController
{
    protected string $model = JobVacancy::class;
    protected string $route = 'vacancies';
    protected string $label = 'Lowongan';
    protected array $usedBy = ['applications'];

    protected function fields(): array
    {
        return [
            'position_id' => ['label' => 'Posisi', 'type' => 'select', 'rules' => 'required|exists:positions,position_id', 'options' => Position::orderBy('title')->pluck('title', 'position_id')->all()],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string'],
            'posted_date' => ['label' => 'Tanggal dibuka', 'type' => 'date', 'rules' => 'required|date'],
            'closing_date' => ['label' => 'Tanggal ditutup (opsional)', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:posted_date'],
            'status' => ['label' => 'Status', 'type' => 'select', 'rules' => 'required|in:open,closed', 'options' => JobVacancy::STATUSES],
        ];
    }

    protected function columns(): array
    {
        return [
            'Posisi' => fn ($item) => $item->position->title,
            'Dibuka' => fn ($item) => $item->posted_date->format('d/m/Y'),
            'Ditutup' => fn ($item) => $item->closing_date?->format('d/m/Y') ?? '-',
            'Status' => fn ($item) => JobVacancy::STATUSES[$item->status] ?? $item->status,
        ];
    }

    // The admin who posted the vacancy
    protected function extra(Request $request): array
    {
        return ['user_id' => $request->user()->user_id];
    }
}
