<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Tampilkan daftar role.
     */
    public function index()
    {
        $roles = Role::latest()->paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Form tambah role.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Simpan role baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name|max:255',
        ]);

        try {
            $name = strtolower($request->name);
            Role::create(['name' => $name]);

            return redirect()->route('admin.roles.index')->with('success', "
                ✅ Role <strong>" . strtoupper($name) . "</strong> berhasil ditambahkan!
            ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal menambah role: ' . $e->getMessage());
            return back()->withInput()->with('error', "
                Terjadi kesalahan saat menambahkan role.<br>
                <small class='text-muted'>Silakan coba lagi nanti.</small>
            ");
        }
    }

    /**
     * Form edit role.
     */
    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    /**
     * Update role.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|max:255|unique:roles,name,' . $role->id,
        ]);

        try {
            $name = strtolower($request->name);
            $role->update(['name' => $name]);

            return redirect()->route('admin.roles.index')->with('success', "
                ✏️ Role <strong>" . strtoupper($name) . "</strong> berhasil diperbarui!
            ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal update role: ' . $e->getMessage());
            return back()->withInput()->with('error', "
                Terjadi kesalahan saat memperbarui role.<br>
                <small class='text-muted'>Silakan coba lagi nanti.</small>
            ");
        }
    }

    /**
     * Hapus role.
     */
    public function destroy(Role $role)
    {
        try {
            if ($role->name === 'admin') {
                return redirect()->route('admin.roles.index')->with('warning', "
                    ⚠️ Role <strong>ADMIN</strong> tidak dapat dihapus untuk menjaga kestabilan sistem.
                ");
            }

            $nama = strtoupper($role->name);
            $role->delete();

            return redirect()->route('admin.roles.index')->with('success', "
                🗑️ Role <strong>{$nama}</strong> berhasil dihapus!
            ");
        } catch (QueryException $e) {
            Log::error('❌ Gagal hapus role: ' . $e->getMessage());
            return back()->with('error', "
                Data gagal dihapus.<br>
                <small class='text-muted'>Pastikan tidak ada pengguna yang masih memakai role ini.</small>
            ");
        }
    }
}
