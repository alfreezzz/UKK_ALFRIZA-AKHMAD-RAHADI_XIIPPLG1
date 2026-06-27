<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use App\Models\Karyawan;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Karyawan::query();

        // Search by nama
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Filter by jabatan
        if ($request->filled('jabatan_id')) {
            $query->where('jabatan_id', $request->jabatan_id);
        }

        $karyawans = $query->latest()->get();
        $jabatans = Jabatan::orderBy('jabatan')->get();

        return view('karyawan.index', compact('karyawans', 'jabatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jabatans = Jabatan::latest()->get();
        return view('karyawan.create', compact('jabatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:karyawans,nik',
            'no_hp' => 'required',
            'email' => 'required|email|unique:karyawans,email',
            'alamat' => 'required',
            'jabatan_id' => 'required|exists:jabatans,id',
        ]);

        Karyawan::create($request->all());

        return redirect()->route('karyawans.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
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
        $karyawan = Karyawan::findOrFail($id);
        $jabatans = Jabatan::latest()->get();
        return view('karyawan.edit', compact('karyawan', 'jabatans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:karyawans,nik,' . $id,
            'no_hp' => 'required',
            'email' => 'required|email|unique:karyawans,email,' . $id,
            'alamat' => 'required',
            'jabatan_id' => 'required|exists:jabatans,id',
        ]);

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($request->all());

        return redirect()->route('karyawans.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Karyawan::findOrFail($id)->delete();
        return redirect()->route('karyawans.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
