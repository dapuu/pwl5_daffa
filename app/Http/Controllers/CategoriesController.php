<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index()
    {
        $categories = Categories::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['category' => 'required|string|max:255']);
        Categories::create($request->only('category'));
        return redirect()->route('categories')
            ->with('message', 'Kategori berhasil ditambahkan!')
            ->with('alert-type', 'success');
    }

    public function edit($id)
    {
        $category = Categories::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['category' => 'required|string|max:255']);
        Categories::findOrFail($id)->update($request->only('category'));
        return redirect()->route('categories')
            ->with('message', 'Kategori berhasil diupdate!')
            ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        Categories::findOrFail($id)->delete();
        return redirect()->route('categories')
            ->with('message', 'Kategori berhasil dihapus!')
            ->with('alert-type', 'success');
    }
}