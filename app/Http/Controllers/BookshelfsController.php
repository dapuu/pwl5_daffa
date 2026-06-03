<?php

namespace App\Http\Controllers;

use App\Models\Bookshelfs;
use Illuminate\Http\Request;

class BookshelfsController extends Controller
{
    public function index()
    {
        $bookshelfs = Bookshelfs::all();
        return view('bookshelfs.index', compact('bookshelfs'));
    }

    public function create()
    {
        return view('bookshelfs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:255',
        ]);
        Bookshelfs::create($request->only(['code', 'name']));
        return redirect()->route('bookshelfs')
            ->with('message', 'Rak buku berhasil ditambahkan!')
            ->with('alert-type', 'success');
    }

    public function edit($id)
    {
        $bookshelf = Bookshelfs::findOrFail($id);
        return view('bookshelfs.edit', compact('bookshelf'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:255',
        ]);
        Bookshelfs::findOrFail($id)->update($request->only(['code', 'name']));
        return redirect()->route('bookshelf')
            ->with('message', 'Rak buku berhasil diupdate!')
            ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        Bookshelfs::findOrFail($id)->delete();
        return redirect()->route('bookshelfs')
            ->with('message', 'Rak buku berhasil dihapus!')
            ->with('alert-type', 'success');
    }
}