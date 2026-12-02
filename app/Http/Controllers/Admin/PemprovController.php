<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemprov;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PemprovController extends Controller
{
    public function profile()
    {
        $pemprov = Pemprov::first(); 

        return view('admin.pemprov.profile', compact('pemprov'));
    }

    public function editProfile()
    {
        $pemprov = Pemprov::first();

        return view('admin.pemprov.profile-edit', compact('pemprov'));
    }

    public function updateProfile(Request $request)
    {
        $pemprov = Pemprov::first();

        $rules = [
            'nama'           => 'required|string|max:150',
            'email'          => ['required','email','max:100', Rule::unique('pemprov')->ignore($pemprov->id)],
            'logo'           => 'nullable|image|max:2048',
            'provinsi_kode'  => 'required|string|max:20',
            'kabupaten_kode' => 'required|string|max:20',
            'kecamatan_kode' => 'required|string|max:20',
            'desa_kode'      => 'required|string|max:20',
            'alamat_detail'  => 'nullable|string|max:255'
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        $validatedData = $request->validate($rules);

        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($request->password);
        } else {
            unset($validatedData['password']);
        }

        if ($request->file('logo')) {
            if ($pemprov->logo) {
                Storage::disk('public')->delete($pemprov->logo);
            }
            $validatedData['logo'] = $request->file('logo')->store('pemprov-logo', 'public');
        }

        $pemprov->update($validatedData);

        return redirect()->route('admin.pemprov.profile')
            ->with('success', 'Profil Pemprov berhasil diperbarui.');
    }

    public function getByProvinsi($kodeProv)
    {
        return Pemprov::where('provinsi_kode', $kodeProv)
            ->select('id','nama','email','logo')
            ->orderBy('nama')
            ->get();
    }
}
