<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SportCategoryController extends Controller
{
    private const ICON_OPTIONS = [
        'court-sport',
        'badminton',
        'futbol',
        'basketball',
        'padel-ball',
        'tennis-ball',
        'table-tennis-paddle-ball',
        'volleyball',
        'bowling-ball',
    ];

    public function index(): View
    {
        $categories = SportCategory::query()
            ->withCount('venues')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'iconOptions' => self::ICON_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:sport_categories,name'],
            'icon' => ['nullable', 'string', 'max:100', Rule::in(self::ICON_OPTIONS)],
        ]);

        $name = trim($validated['name']);

        SportCategory::query()->create([
            'name' => $name,
            'slug' => $this->generateUniqueSlug($name),
            'icon' => $validated['icon'] ?: 'court-sport',
        ]);

        return redirect()
            ->route('admin.sport-categories.index')
            ->with('success', __('admin.categories.created'));
    }

    public function edit(SportCategory $sportCategory): View
    {
        return view('admin.categories.edit', [
            'category' => $sportCategory,
            'iconOptions' => self::ICON_OPTIONS,
        ]);
    }

    public function update(Request $request, SportCategory $sportCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('sport_categories', 'name')->ignore($sportCategory->id)],
            'icon' => ['nullable', 'string', 'max:100', Rule::in(self::ICON_OPTIONS)],
        ]);

        $sportCategory->update([
            'name' => trim($validated['name']),
            'icon' => $validated['icon'] ?: 'court-sport',
        ]);

        return redirect()
            ->route('admin.sport-categories.index')
            ->with('success', __('admin.categories.updated'));
    }

    public function destroy(SportCategory $sportCategory): RedirectResponse
    {
        if ($sportCategory->venues()->exists()) {
            return back()->with('error', __('admin.categories.delete_blocked'));
        }

        $sportCategory->delete();

        return redirect()
            ->route('admin.sport-categories.index')
            ->with('success', __('admin.categories.deleted'));
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (SportCategory::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
