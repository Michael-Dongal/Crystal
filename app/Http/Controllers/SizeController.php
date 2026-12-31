<?php

namespace App\Http\Controllers;

use App\Models\Size;

class SizeController extends CrudController
{
    protected string $model = Size::class;
    protected string $route = 'sizes';
    protected string $label = 'Ukuran';
    protected array $usedBy = ['variants'];

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:50'],
            'description' => ['label' => 'Keterangan', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nama' => fn ($item) => $item->name,
            'Keterangan' => fn ($item) => $item->description ?: '-',
        ];
    }
}
