<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
{

    public function index()
    {
        $siswa = Siswa::all(); // SELECT * FROM siswa
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        // MENAMPILKAN FORM
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama' => 'required|min:3|max:64',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ], [
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah ada, silahkan ganti data NIS',
            'nama.required' => 'Nama harus diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'nama.max' => 'Nama maksimal 64 karakter',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
        ]);

        $siswa = Siswa::create($request->all()); // INSERT INTO siswa (nis, nama, jenis_kelamin, alamat) VALUES ($request->nis, $request->nama, $request->jenis_kelamin, $request->alamat)
        return redirect()->route('siswa.index');
    }

    public function show($id)
    {
        // Memanggil model -> find($id)
        $siswa = Siswa::find($id); // SELECT * FROM siswa WHERE id = $id
        return view('siswa.show', compact('siswa'));
    }

    public function edit($id)
    {
        // MENAMPILKAN FORM EDIT
        $siswa = Siswa::find($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis,' . $id,
            'nama' => 'required|min:3|max:64',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ], [
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah ada, silahkan ganti data NIS',
            'nama.required' => 'Nama harus diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'nama.max' => 'Nama maksimal 64 karakter',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
        ]);

        $siswa = Siswa::find($id);
        $siswa->update($request->all()); // UPDATE siswa SET ... WHERE id = $id
        return redirect()->route('siswa.index');
    }

    public function destroy($id)
    {
        $siswa = Siswa::find($id)->delete(); // DELETE FROM siswa WHERE id = $id
        return redirect()->back();
    }
}
