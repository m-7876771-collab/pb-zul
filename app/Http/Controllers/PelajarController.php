<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelajar;


class PelajarController extends Controller
{
     public function index()
    {
        $pelajars = Pelajar::paginate(25);  // hadkan 25 rekod
        return view('index', compact('pelajars'));
    }

    // 📌 Papar borang tambah
    public function create()
    {
        return view('insert');
    }

    // 📌 Simpan data pelajar baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_matrik' => 'required|unique:pelajars',
            'cgpa' => 'required|numeric|between:0,4',
        ]);

        Pelajar::create($request->all());
        return redirect()->route('pelajar.index')->with('success', 'Rekod pelajar berjaya ditambah!');
    }

    // 📌 Papar borang kemaskini
    public function edit(Pelajar $pelajar)
    {
        return view('update', compact('pelajar'));
    }

    // 📌 Kemaskini data pelajar
    public function update(Request $request, Pelajar $pelajar)
    {
        $request->validate([
            'nama' => 'required',
            'no_matrik' => 'required|unique:pelajars,no_matrik,' . $pelajar->id,
            'cgpa' => 'required|numeric|between:0,4',
        ]);

        $pelajar->update($request->all());
        return redirect()->route('pelajar.index')->with('success', 'Rekod pelajar berjaya dikemaskini!');
    }

    // 📌 Padam data pelajar
    public function destroy(Pelajar $pelajar)
    {
        $pelajar->delete();
        return redirect()->route('pelajar.index')->with('success', 'Rekod pelajar berjaya dipadam!');
    }
}
