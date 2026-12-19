<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Small shared CRUD screen. Every admin section (videos, packages, honor
 * board, schedule...) is described by a field schema instead of its own
 * hand-written controller and form, so the panel stays consistent and a new
 * manageable content type costs one small class.
 */
abstract class ResourceController extends Controller
{
    protected string $model;
    protected string $title = '';
    protected string $routeName = '';
    protected string $orderBy = 'position';
    protected string $orderDir = 'asc';

    /** @var array<int,array{key:string,label:string}> */
    protected array $columns = [];

    /** @var array<int,array<string,mixed>> */
    protected array $fields = [];

    /** @var array<string,mixed> */
    protected array $rules = [];

    /** @var array<string,string> */
    protected array $attributes = [];

    public function index(Request $request): View
    {
        $query = $this->model::query()->orderBy($this->orderBy, $this->orderDir);

        $editing = null;
        if ($request->filled('edit')) {
            $editing = $this->model::find($request->integer('edit'));
        }

        return view('admin.crud', [
            'title' => $this->title,
            'routeName' => $this->routeName,
            'columns' => $this->columns,
            'fields' => $this->fields,
            'items' => $query->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules, [], $this->attributes);
        $this->model::create($this->prepare($request, $data));

        return back()->with('status', 'اتضاف بنجاح.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $data = $request->validate($this->rules, [], $this->attributes);
        $item->update($this->prepare($request, $data));

        return redirect()->route($this->routeName.'.index')->with('status', 'اتحفظ بنجاح.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->model::findOrFail($id)->delete();

        return back()->with('status', 'اتحذف.');
    }

    /** Normalise checkbox / number / nullable values before saving. */
    protected function prepare(Request $request, array $data): array
    {
        foreach ($this->fields as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'text';

            if ($type === 'checkbox' && $request->has($name)) {
                $data[$name] = $request->boolean($name);
            }

            if (($field['nullable'] ?? false) && array_key_exists($name, $data) && $data[$name] === '') {
                $data[$name] = null;
            }
        }

        return $data;
    }
}
