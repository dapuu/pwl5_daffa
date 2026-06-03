<?php

namespace App\Http\Controllers;

use App\Models\Loans;
use App\Models\Userss;
use Illuminate\Http\Request;

class LoansController extends Controller
{
    public function index()
    {
        $loans = Loans::with('user')->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $users = Userss::all();
        return view('loans.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_npm'  => 'required|exists:users,npm',
            'loan_at'   => 'required|date',
            'return_at' => 'required|date|after_or_equal:loan_at',
        ]);
        Loans::create($request->only(['user_npm', 'loan_at', 'return_at']));
        return redirect()->route('loans')
            ->with('message', 'Peminjaman berhasil ditambahkan!')
            ->with('alert-type', 'success');
    }

    public function edit($id)
    {
        $loan = Loans::findOrFail($id);
        $users = Userss::all();
        return view('loans.edit', compact('loan', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_npm'  => 'required|exists:users,npm',
            'loan_at'   => 'required|date',
            'return_at' => 'required|date|after_or_equal:loan_at',
        ]);
        Loans::findOrFail($id)->update($request->only(['user_npm', 'loan_at', 'return_at']));
        return redirect()->route('loans')
            ->with('message', 'Peminjaman berhasil diupdate!')
            ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        Loans::findOrFail($id)->delete();
        return redirect()->route('loans')
            ->with('message', 'Peminjaman berhasil dihapus!')
            ->with('alert-type', 'success');
    }
}