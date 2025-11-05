<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller // <-- HANYA SATU DEFINISI INI
{
    /**
     * Menampilkan daftar semua Admin.
     */
    public function index()
    {
        // ... (metode index)
        $admins = User::latest()->paginate(15);
        return view('admin.users.index', compact('admins'));
    }

    /**
     * Menampilkan form untuk menambah Admin baru.
     */
    public function create()
    {
        // ... (metode create)
        return view('admin.users.create');
    }

    /**
     * Menyimpan Admin baru ke database.
     */
    public function store(Request $request)
    {
        // ... (metode store)
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], 
        ]);

        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']), 
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Admin baru berhasil ditambahkan!');
    }
    
    // METHOD EDIT
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // METHOD UPDATE
    public function update(Request $request, User $user)
    {
        // ... (metode update)
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
        
        $validatedData = $request->validate($rules);

        $dataToUpdate = ['name' => $validatedData['name'], 'email' => $validatedData['email']];

        if (!empty($validatedData['password'])) {
            $dataToUpdate['password'] = Hash::make($validatedData['password']);
        }

        $user->update($dataToUpdate);

        return redirect()->route('admin.users.index')->with('success', 'Data admin berhasil diperbarui!');
    }

    // METHOD DESTROY
    public function destroy(User $user)
    {
        // ... (metode destroy)
        if (Auth::id() == $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil dihapus.');
    }
}