<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NavItemController extends Controller
{
    public function index()
    {
        return view('admin.navbar.index', [
            'items' => NavItem::with('parent')->orderBy('sort_order')->get(),
            'parents' => NavItem::whereNull('parent_id')->orderBy('label')->get(),
        ]);
    }

    public function store(Request $request)
    {
        NavItem::create($this->validated($request));

        return redirect()->route('admin.navbar.index')->with('success', 'Menu ditambahkan.');
    }

    public function update(Request $request, NavItem $navItem)
    {
        $navItem->update($this->validated($request, $navItem));

        return redirect()->route('admin.navbar.index')->with('success', 'Menu diperbarui.');
    }

    public function destroy(NavItem $navItem)
    {
        $navItem->delete();

        return redirect()->route('admin.navbar.index')->with('success', 'Menu dihapus.');
    }

    public function toggle(NavItem $navItem)
    {
        $navItem->update(['is_active' => ! $navItem->is_active]);

        return back()->with('success', 'Status menu diubah.');
    }

    private function validated(Request $request, ?NavItem $navItem = null): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:nav_items,id', Rule::notIn([$navItem?->id])],
            'target' => ['required', Rule::in(['_self', '_blank'])],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if (! empty($data['parent_id'])) {
            $parent = NavItem::find($data['parent_id']);

            if ($parent->parent_id || $navItem?->children()->exists()) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Maksimal dua tingkat menu: induk harus menu utama dan item tidak boleh punya sub-menu.',
                ]);
            }
        }

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
