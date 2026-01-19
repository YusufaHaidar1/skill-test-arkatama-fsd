<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    // Display data Owner
    public function index()
    {
        $owners = Owner::all();
        return view('owners.index', compact('owners'));
    }

    // Buat data Owner
    public function create()
    {
        return view('owners.create');
    }

    // Simpan data Owner
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string|unique:owners,phone',
        ]);

        Owner::create([
            'name' => strtoupper($request->name),
            'phone' => $request->phone,
            'verified' => $request->has('verified'),
        ]);

        return redirect()->route('owners.index')
            ->with('success','Data pemilik berhasil ditambahkan');
    }

    // Edit data Owner
    public function edit(Owner $owner)
    {
        return view('owners.edit', compact('owner'));
    }

    // Update data Owner
    public function update(Request $request, Owner $owner)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string|unique:owners,phone,' . $owner->id,
        ]);

        $owner->update([
            'name' => strtoupper($request->name),
            'phone' => $request->phone,
            'verified' => $request->has('verified'),
        ]);

    return redirect()->route('owners.index')
        ->with('success','Data pemilik berhasil diupdate');
    }

    // Hapus data Owner
    public function destroy(Owner $owner)
    {
        // Cegah hapus jika masih punya hewan
        if ($owner->pets()->count() > 0) {
            return back()->withErrors('Pemilik masih memiliki hewan');
        }

        $owner->delete();

        return redirect()->route('owners.index')
            ->with('success','Data pemilik berhasil dihapus');
    }
}
