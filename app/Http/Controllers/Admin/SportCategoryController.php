<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SportCategoryController extends Controller
{
    public function index(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function create(): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function store(Request $request): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function edit(SportCategory $sportCategory): View
    {
        abort(501, 'Not implemented yet.');
    }

    public function update(Request $request, SportCategory $sportCategory): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }

    public function destroy(SportCategory $sportCategory): RedirectResponse
    {
        abort(501, 'Not implemented yet.');
    }
}
