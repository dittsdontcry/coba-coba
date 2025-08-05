<?php


namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan daftar siswa
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    // Menampilkan form untuk menambah siswa
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'class' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Simpan gambar jika ada
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('images', 'public') : null;
    
        // Simpan data siswa
        Siswa::create([
            'name' => $request->name,
            'class' => $request->class,
            'image' => $imagePath,
        ]);
    
        return redirect()->route('siswa.index');
    }
    

    // Menampilkan form untuk mengedit siswa
    public function edit($id)
    {
        $siswa = Siswa::find($id);
        return view('siswa.edit', compact('siswa'));
    }

    // Mengupdate data siswa
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'class' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $siswa = Siswa::find($id);
        $siswa->name = $request->name;
        $siswa->class = $request->class;

        // Jika ada gambar baru, update gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($siswa->image) {
                unlink(storage_path('app/public/'.$siswa->image));
            }
            $siswa->image = $request->file('image')->store('images', 'public');
        }

        $siswa->save();
        return redirect()->route('siswa.index');
    }

    // Menghapus siswa
    // Menghapus siswa
    public function destroy($id)
    {
         $siswa = Siswa::find($id);
    
        // Jika ada gambar, hapus gambar
        if ($siswa->image) {
            unlink(storage_path('app/public/'.$siswa->image));
        }

        // Hapus data siswa
        $siswa->delete();

        return redirect()->route('siswa.index');
    }

}
