<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $mapel = Mapel::withCount('guru')->paginate(10);
         return view('admin.mapel.index', compact('mapel'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
        'nama_mapel' => ['required','string','max:100','unique:tbl_mapel,nama_mapel']
         ]);
         Mapel::create($data);
         return redirect()->route('admin.mapel.index')->with('success','Mapel ditambahkan.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $mapel = Mapel::findOrFail($id);
         return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $mapel = Mapel::findOrFail($id);
         $data = $request->validate([
            'nama_mapel' => ['required','string','max:100',
            Rule::unique('tbl_mapel','nama_mapel')->ignore($mapel->id_mapel,'id_mapel')]
     ]);
    $mapel->update($data);
     return redirect()->route('admin.mapel.index')->with('success','Mapel diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete(); // gagal jika masih dipakai oleh tbl_guru
        return redirect()->route('admin.mapel.index')->with('success','Mapel dihapus.');

    }
}
