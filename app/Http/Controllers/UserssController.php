<?php

namespace App\Http\Controllers;

use App\Models\Userss;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserssController extends Controller
{
    public function index()
    {
        $users = Userss::all();
        return view('userss.index', compact('users'));
    }

    public function create()
    {
        return view('userss.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'npm'        => 'required|unique:users,npm',
            'username'   => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
        ]);

        Userss::create([
            'npm'        => $request->npm,
            'username'   => $request->username,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        return redirect()->route('userss')
            ->with('message', 'User berhasil ditambahkan!')
            ->with('alert-type', 'success');
    }

    public function edit($id)
    {
        $user = Userss::findOrFail($id);
        return view('userss.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = Userss::findOrFail($id);

        $request->validate([
            'username'   => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $id . ',npm',
        ]);

        $data = $request->only(['username', 'first_name', 'last_name', 'email']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('userss')
            ->with('message', 'User berhasil diupdate!')
            ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        Userss::findOrFail($id)->delete();
        return redirect()->route('userss')
            ->with('message', 'User berhasil dihapus!')
            ->with('alert-type', 'success');
    }
}