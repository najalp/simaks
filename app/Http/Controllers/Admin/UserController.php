<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::orderBy('name')->get();

        $query = User::orderBy('created_at', 'desc');

        if ($request->has('role') && $request->role !== null) {
            $query->role($request->role);
        }

        if ($request->has('search') && $request->search != '') {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword) {
                $q->where('user_id', 'LIKE', "%{$keyword}%")
                  ->orWhere('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('email', 'LIKE', "%{$keyword}%");
            });
        }

        $users = $query->paginate(10);

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users',
            'role_name' => 'required|exists:roles,name',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        if ($request->role_name === 'admin') {
            $request->validate(['kode_admin' => 'nullable|numeric']);
        }

        if ($request->role_name === 'pemprov') {
            $request->validate(['kode_pemprov' => 'nullable|numeric']);
        }

        try {
            $user = User::create([
                'name'         => $request->name,
                'email'        => $request->email,
                'password'     => Hash::make($request->password),
                'kode_admin'   => $request->role_name === 'admin' ? $request->kode_admin : null,
                'kode_pemprov' => $request->role_name === 'pemprov' ? $request->kode_pemprov : null,
            ]);

            $user->assignRole($request->role_name);

            return redirect()->route('admin.users.index')
                ->with('success', "Pengguna {$user->name} berhasil ditambahkan!");

        } catch (QueryException $e) {
            Log::error('Gagal menambah pengguna: '.$e->getMessage());
            return back()->withInput()->with('error', "Terjadi kesalahan.");
        }
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email,' . $user->id,
            'role_name' => 'required|exists:roles,name',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $request->validate($rules);

        if ($request->role_name === 'admin') {
            $request->validate(['kode_admin' => 'nullable|numeric']);
        }

        if ($request->role_name === 'pemprov') {
            $request->validate(['kode_pemprov' => 'nullable|numeric']);
        }

        try {
            $data = [
                'name'         => $request->name,
                'email'        => $request->email,
                'kode_admin'   => $request->role_name === 'admin' ? $request->kode_admin : null,
                'kode_pemprov' => $request->role_name === 'pemprov' ? $request->kode_pemprov : null,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);
            $user->syncRoles($request->role_name);

            $roleFilter = $request->input('redirect_role');

            return redirect()->route('admin.users.index', ['role' => $roleFilter])
                ->with('success', "Pengguna {$user->name} berhasil diperbarui!");

        } catch (QueryException $e) {
            Log::error('Gagal update pengguna: '.$e->getMessage());
            return back()->withInput()->with('error', "Terjadi kesalahan.");
        }
    }

    public function destroy(Request $request, User $user)
    {
        try {
            if ($user->hasRole('admin')) {
                $roleFilter = $request->input('redirect_role');
                
                return redirect()->route('admin.users.index', ['role' => $roleFilter])
                    ->with('warning', "Pengguna {$user->name} adalah Admin dan tidak bisa dihapus.");
            }

            $nama = $user->name;
            $user->delete();

            $roleFilter = $request->input('redirect_role');

            return redirect()->route('admin.users.index', ['role' => $roleFilter])
                ->with('success', "Pengguna {$nama} berhasil dihapus!");

        } catch (QueryException $e) {
            Log::error('Gagal hapus pengguna: '.$e->getMessage());
            return back()->with('error', "Terjadi kesalahan.");
        }
    }
}