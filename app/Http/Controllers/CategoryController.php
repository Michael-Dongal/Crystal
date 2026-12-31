<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends CrudController
{
    protected string $model = Category::class;
    protected string $route = 'categories';
    protected string $label = 'Kategori';
    protected array $usedBy = ['products'];

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:100'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Nama' => fn ($item) => $item->name,
            'Deskripsi' => fn ($item) => $item->description ?: '-',
        ];
    }
}
