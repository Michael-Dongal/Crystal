<?php

namespace App\Http\Controllers;

use App\Models\Position;

class PositionController extends CrudController
{
    protected string $model = Position::class;
    protected string $route = 'positions';
    protected string $label = 'Posisi';
    protected array $usedBy = ['employees', 'vacancies'];

    protected function fields(): array
    {
        return [
            'title' => ['label' => 'Nama posisi', 'type' => 'text', 'rules' => 'required|string|max:100'],
            'base_salary' => ['label' => 'Gaji pokok (Rp)', 'type' => 'number', 'rules' => 'required|numeric|min:0|max:9999999999'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Posisi' => fn ($item) => $item->title,
            'Gaji pokok' => fn ($item) => 'Rp ' . number_format((float) $item->base_salary, 0, ',', '.'),
        ];
    }
}
