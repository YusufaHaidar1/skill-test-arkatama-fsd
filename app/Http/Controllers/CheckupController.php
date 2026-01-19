<?php

namespace App\Http\Controllers;

use App\Models\Checkup;
use App\Models\Pets;
use App\Models\Treatment;
use Illuminate\Http\Request;

class CheckupController extends Controller
{
    // Display data checkup
    public function index()
    {
        $checkups = Checkup::with(['pet.owner', 'treatment'])->get();
        return view('checkups.index', compact('checkups'));
    }

    // Buat data checkup 
    public function create()
    {
        $pets = Pets::with('owner')->get();
        $treatments = Treatment::all();

        return view('checkups.create', compact('pets', 'treatments'));
    }

    // Simpan data checkup
    public function store(Request $request)
    {
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'treatment_id' => 'required|exists:treatments,id',
            'checkup_date' => 'required|date',
        ]);

        Checkup::create([
            'pet_id' => $request->pet_id,
            'treatment_id' => $request->treatment_id,
            'checkup_date' => $request->checkup_date,
            'note' => $request->note
        ]);

        return redirect()->route('checkups.index')
            ->with('success', 'Data Checkup berhasil ditambahkan.');
    }

    // Edit data checkup
    public function edit(Checkup $checkup)
    {
        $pets = Pets::all();
        $treatments = Treatment::all();
        return view('checkups.edit', compact('checkup','pets','treatments'));
    }

    // Update data checkup
    public function update(Request $request, Checkup $checkup)
    {
        $request->validate([
            'pet_id' => 'required',
            'treatment_id' => 'required',
            'checkup_date' => 'required|date'
        ]);

        $checkup->update($request->all());

        return redirect()->route('checkups.index')
            ->with('success','Data pemeriksaan diperbarui');
    }

    // Hapus data checkup
    public function destroy(Checkup $checkup)
    {
        $checkup->delete();

        return redirect()->route('checkups.index')
            ->with('success','Data pemeriksaan dihapus');
    }

}
