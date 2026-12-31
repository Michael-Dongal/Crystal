<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

// Shared list/add/edit/delete for the simple admin pages
abstract class CrudController extends Controller
{
    protected string $model;       // e.g. Category::class
    protected string $route;       // e.g. categories
    protected string $label;       // e.g. Kategori

    // ['column' => ['label' => ..., 'type' => text|textarea|number|date|select, 'rules' => ..., 'options' => []]]
    abstract protected function fields(): array;

    // Text shown in the list, one entry per table column: ['Heading' => fn ($item) => value]
    abstract protected function columns(): array;

    // Relations that block deleting while they still have rows
    protected array $usedBy = [];

    public function index()
    {
        $items = $this->model::query()->orderByDesc((new $this->model)->getKeyName())->paginate(10);

        return view('admin.crud.index', $this->page(['items' => $items, 'columns' => $this->columns()]));
    }

    public function create()
    {
        return $this->form(new $this->model());
    }

    public function store(Request $request)
    {
        $this->model::create($this->extra($request) + $this->validated($request));

        return $this->done('ditambahkan');
    }

    public function edit(string $id)
    {
        return $this->form($this->model::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $this->model::findOrFail($id)->update($this->validated($request));

        return $this->done('disimpan');
    }

    public function destroy(string $id)
    {
        $item = $this->model::findOrFail($id);

        foreach ($this->usedBy as $relation) {
            if ($item->$relation()->exists()) {
                return back()->with('error', $this->label . ' ini masih dipakai, jadi tidak bisa dihapus.');
            }
        }
        $item->delete();

        return $this->done('dihapus');
    }

    // Values added when creating that are not on the form
    protected function extra(Request $request): array
    {
        return [];
    }

    private function form(Model $item)
    {
        return view('admin.crud.form', $this->page(['item' => $item, 'fields' => $this->fields()]));
    }

    private function page(array $data): array
    {
        return $data + ['route' => $this->route, 'label' => $this->label];
    }

    private function validated(Request $request): array
    {
        $fields = $this->fields();

        return $request->validate(
            array_map(fn ($f) => $f['rules'], $fields),
            [],
            array_map(fn ($f) => strtolower($f['label']), $fields)
        );
    }

    private function done(string $verb)
    {
        return redirect()->route('admin.' . $this->route . '.index')
            ->with('status', $this->label . ' ' . $verb . '.');
    }
}
