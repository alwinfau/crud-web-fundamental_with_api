<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoriesController extends Controller
{
    public function index()
    {
        $datas = Categories::latest()->paginate(10);
        $item_trash = Categories::onlyTrashed()->latest()->withTrashed()->paginate(10);

        return view('categories.index', compact('datas', 'item_trash'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required'
        ]);

        Categories::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'is_active' => $request->is_active
        ]);

        return redirect()->route('categories');
    }

    public function edit(string $id)
    {
        $categories = Categories::findOrFail($id);
        return view('categories.edit', compact('categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required'
        ]);
        $categories = Categories::findOrFail($id);
        $categories->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'is_active' => $request->is_active
        ]);
        return redirect()->route('categories');
    }

    public function destroy($id)
    {
        $item = Categories::FindorFail($id);
        $item->delete();
        return back();
    }

    public function restore($id)
    {
        $item = Categories::onlyTrashed()->FindorFail($id);
        $item->restore();
        return back();
    }

    public function forceDelete($id)
    {
        $item = Categories::onlyTrashed()->FindorFail($id);
        $item->forceDelete();
        return back();
    }

    public function restoreAll()
    {
        Categories::onlyTrashed()->restore();
        return back();
    }

    public function forceDeleteAll()
    {
        Categories::onlyTrashed()->forceDelete();
        return back();
    }
}
