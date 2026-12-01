<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount('films')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        Category::create($data);

        return to_route('admin.categories.index')->with('status', 'Жанр добавлен.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents' => Category::query()->where('id', '!=', $category->id)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedData($request, $category);
        $category->update($data);

        return to_route('admin.categories.index')->with('status', 'Жанр обновлён.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return to_route('admin.categories.index')->with('status', 'Жанр удалён.');
    }

    private function validatedData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
        ]);

        $parentId = $data['parent_id'] ?? null;
        if ($category && $parentId !== null) {
            $descendantIds = $this->descendantIds($category->children);

            if ((int) $parentId === $category->id || in_array((int) $parentId, $descendantIds, true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'parent_id' => 'Нельзя назначить жанр родителем самого себя или своего потомка.',
                ]);
            }
        }

        return $data;
    }

    /** @param Collection<int, Category> $children */
    private function descendantIds(Collection $children): array
    {
        $ids = [];
        foreach ($children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->descendantIds($child->children));
        }

        return $ids;
    }
}
