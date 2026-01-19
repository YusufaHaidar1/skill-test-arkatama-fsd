<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\Pets;
use Illuminate\Http\Request;

class PetController extends Controller
{
    //Display data hewan
    public function index()
    {
        $pets = Pets::with('owner')->get();
        return view ('pets.index', compact('pets'));
    }

    //Form tambah data hewan
    public function create()
    {
        $owners = Owner::where('verified', true)->get();
        return view('pets.create', compact('owners'));
    }

    //Simpan data hewan
    public function store(Request $request)
    {
        $request->validate([
            'pet_raw' => 'required|string',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $ownerValid = Owner::where('id', $request->owner_id)
            ->where('verified', true)
            ->exists();

        if (!$ownerValid) {
            return back()->withErrors('Pemilik belum terverifikasi');
        }

        // Membersihkan spasi
        $raw = trim($request->pet_raw);
        $raw = preg_replace('/\s+/', ' ', $raw);

        $pattern = '/^(.+?)\s+(.+?)\s+(\d+)\s*(tahun|thn|th)?\s+([\d.,]+)\s*(kg)?$/i';
        if (!preg_match($pattern, $raw, $matches)) {
            return back()->withErrors('Format input data hewan tidak valid')->withInput();
        }

        // Ambil data
        $name   = strtoupper($matches[1]);
        $type   = strtoupper($matches[2]);
        $age    = (int) $matches[3];
        $weight = str_replace(',', '.', $matches[5]);

        // Validasi Angka
        if ($age <= 0 || !is_numeric($weight)) {
            return back()->withErrors('Usia atau Berat hewan tidak valid');
        }

        // Validasi Owner
        $exists = Pets::where('owner_id', $request->owner_id)
                        ->where('name', $name)
                        ->where('type', $type)
                        ->exists();

        if ($exists) {
            return back()->withErrors('Hewan dengan nama dan jenis yang sama sudah terdaftar untuk pemilik ini');
        }

        // Generate Kode Hewan
        $petCode = $this->generatePetCode($request->owner_id);

        // Simpan data hewan
        Pets::create([
            'owner_id' => $request->owner_id,
            'pet_code' => $petCode,
            'name'     => $name,
            'type'     => $type,
            'age'      => $age,
            'weight'   => $weight
        ]);

        return redirect()->route('pets.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    //Generate Kode Hewan
    private function generatePetCode($ownerId)
    {
        do {
            $time = now()->format('Hi');
            $owner = str_pad($ownerId, 4, '0', STR_PAD_LEFT);

            $count = Pets::where('owner_id', $ownerId)->count() + 1;
            $seq = str_pad($count, 4, '0', STR_PAD_LEFT);

            $code = $time . $owner . $seq;
        } while (Pets::where('pet_code', $code)->exists());
        
        return $code;
    }

    //Form edit data hewan
    public function edit(Pets $pet)
    {
        $owners = Owner::where('verified', true)->get();
        return view('pets.edit', compact('pet','owners'));
    }

    //Update data hewan
    public function update(Request $request, Pets $pet)
    {
        $request->validate([
            'pet_raw' => 'required|string',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $ownerValid = Owner::where('id', $request->owner_id)
            ->where('verified', true)
            ->exists();

        if (!$ownerValid) {
            return back()->withErrors('Pemilik belum terverifikasi');
        }

        // Membersihkan spasi
        $raw = trim($request->pet_raw);
        $raw = preg_replace('/\s+/', ' ', $raw);

        $pattern = '/^(.+?)\s+(.+?)\s+(\d+)\s*(tahun|thn|th)?\s+([\d.,]+)\s*(kg)?$/i';
        if (!preg_match($pattern, $raw, $matches)) {
            return back()->withErrors('Format input data hewan tidak valid')->withInput();
        }

        // Ambil data
        $name   = strtoupper($matches[1]);
        $type   = strtoupper($matches[2]);
        $age    = (int) $matches[3];
        $weight = str_replace(',', '.', $matches[5]);

        // Validasi Angka
        if ($age <= 0 || !is_numeric($weight)) {
            return back()->withErrors('Usia atau Berat hewan tidak valid');
        }

        // Validasi Owner
        $exists = Pets::where('owner_id', $request->owner_id)
                        ->where('name', $name)
                        ->where('type', $type)
                        ->where('id', '!=', $pet->id)
                        ->exists();

        if ($exists) {
            return back()->withErrors('Hewan dengan nama dan jenis yang sama sudah terdaftar untuk pemilik ini');
        }

        $pet->update([
            'owner_id' => $request->owner_id,
            'name' => $name,
            'type' => $type,
            'age' => $age,
            'weight' => $weight,
        ]);

        return redirect()->route('pets.index')
             ->with('success', 'Data hewan berhasil diupdate.');
    }

    //Hapus data hewan
    public function destroy(Pets $pet)
    {
        if ($pet->checkups()->count() > 0) {
            return back()->withErrors('Hewan masih memiliki riwayat checkup');
        }

        $pet->delete();

        return redirect()->route('pets.index')
            ->with('success','Data hewan berhasil dihapus');
    }

}