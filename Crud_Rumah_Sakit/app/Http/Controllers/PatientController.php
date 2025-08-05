<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Menampilkan daftar pasien
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    // Menampilkan form tambah pasien
    public function create()
    {
        return view('patients.create');
    }

    // Menyimpan data pasien baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'gender' => 'required',
            'diagnosis' => 'required',
            'admission_date' => 'required|date',
        ]);

        // Simpan data pasien baru
        Patient::create($request->all());
        return redirect()->route('patients.index');
    }

    // Menampilkan form edit pasien
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    // Memperbarui data pasien
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',

            'gender' => 'required',
            'diagnosis' => 'required',
            'admission_date' => 'required|date',
        ]);

        $patient = Patient::findOrFail($id);
        $patient->update($request->all());
        return redirect()->route('patients.index');
    }

    // Menghapus pasien
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();
        return redirect()->route('patients.index');
    }
}

