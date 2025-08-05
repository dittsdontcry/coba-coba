<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tokos = Toko::all(); // Ambil semua data dari tabel 'tokos'
        return view('toko.index', compact('tokos')); // Kirim ke view
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('toko.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'buah'=>'required',
            'harga'=>'required',
            'stok'=>'required'
        ]);

        Toko::create($validate);
        return redirect()->route('toko.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Toko $toko)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Toko $toko)
    {
        return view('toko.edit', compact('toko'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Toko $toko)
    {
        $validate = $request->validate([
            'buah'=>'required',
            'harga'=>'required',
            'stok'=>'required'
        ]);
        $toko->update($validate);
        return redirect()->route('toko.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Toko $toko)
    {
        $toko->delete();
        return redirect()->route('toko.index');
    }
}
