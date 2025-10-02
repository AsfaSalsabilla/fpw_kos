<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Kos::all();
        return view('index', compact('data')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama' => 'required|string|max:255',
            'umur' => 'required|integer|max:255',
            'jenjang' => 'required|string|max:255',
        ]);
        Kos::create($validasi);
        return redirect()->route('kos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kos = Kos::findOrFail($id);
        return view('kos.show', compact('kos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kos = Kos::find($id);
        return view('edit', compact('kos')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kos = Kos::find($id);
        $kos->update($request->all());
        return redirect()->route('kos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kos = Kos::find($id);
        $kos->delete();
        return redirect()->route('kos.index');
    }
}
