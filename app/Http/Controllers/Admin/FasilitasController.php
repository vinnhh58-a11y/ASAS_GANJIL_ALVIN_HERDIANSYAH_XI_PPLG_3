<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $fasilitas = Fasilitas::latest()->paginate(10);
       return view('admin.fasilitas.index', compact('fasilitas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fasilitas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'judul' => ['required','string','max:150'],
        'deskripsi' => ['nullable','string'],
        'foto' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);
         if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('fasilitas','public');
        }
        Fasilitas::create($data);
        return redirect()->route('admin.fasilitas.index')->with('success','Fasilitas ditambahkan.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $fasilitas = Fasilitas::findOrFail($id);
         return view('admin.fasilitas.edit', compact('fasilitas'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
    $data = $request->validate([
        'judul' => ['required','string','max:150'],
        'deskripsi' => ['nullable','string'],
        'foto' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
    ]);
    if ($request->hasFile('foto')) {
        if ($fasilitas->foto) Storage::disk('public')->delete($fasilitas->foto);
        $data['foto'] = $request->file('foto')->store('fasilitas','public');
    }
    $fasilitas->update($data);
    return redirect()->route('admin.fasilitas.index')->with('success','Fasilitas diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $fasilitas = Fasilitas::findOrFail($id);
         if ($fasilitas->foto) Storage::disk('public')->delete($fasilitas->foto);
         $fasilitas->delete();
          return redirect()->route('admin.fasilitas.index')->with('success','Fasilitas dihapus.');

    }
}
