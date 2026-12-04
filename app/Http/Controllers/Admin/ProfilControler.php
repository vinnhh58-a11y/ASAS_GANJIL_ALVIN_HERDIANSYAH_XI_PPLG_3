<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fasilitas;

class ProfilControler extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit()
    {
         $profil = Profil::first();
        return view('admin.profil.edit', compact('profil'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        

        $data = $request->validate([
            'nama' => ['required','string','max:150'],
            'kelas_jurusan' => ['nullable','string','max:100'],
            'info_singkat' => ['nullable','string'],
            'email' => ['nullable','email','max:255'],
        ]);
        $profil = Profil::first();
        if ($profil) {
            $profil->update($data);
        } else {
            Profil::create($data);
        }
 
        return redirect()->route('admin.profil.edit')
            ->with('success','Profil disimpan.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
