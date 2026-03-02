<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // READ
    public function index()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa.index', compact('data'));
    }

    // FORM CREATE
    public function create()
    {
        return view('mahasiswa.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'fakultas' => 'required',
            'jurusan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]);

        Mahasiswa::create($request->all());

        return redirect('/mahasiswa')->with('success', 'Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('data'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'fakultas' => 'required',
            'jurusan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]);

        $data = Mahasiswa::findOrFail($id);
        $data->update($request->all());

        return redirect('/mahasiswa')->with('success', 'Data berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect('/mahasiswa')->with('success', 'Data berhasil dihapus');
    }
}
