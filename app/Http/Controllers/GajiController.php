<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\Karyawan;
use App\Models\Periode;

class GajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gaji::query();

        // Search by karyawan nama
        if ($request->filled('search')) {
            $query->whereHas('karyawan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by periode
        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        $gajis = $query->latest()->get();
        $periodes = Periode::orderBy('periode_awal', 'desc')->get();

        return view('gaji.index', compact('gajis', 'periodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $karyawans = Karyawan::latest()->get();
        $periodes = Periode::latest()->get();
        return view('gaji.create', compact('karyawans', 'periodes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'gaji_pokok' => 'required|numeric',
            'lembur' => 'required|numeric',
            'pinjaman_karyawan' => 'required|numeric',
            'periode_id' => 'required|exists:periodes,id',
        ]);

        $total_penghasilan = $request->gaji_pokok + $request->lembur;
        $total_potongan = $request->pinjaman_karyawan;
        $gaji_bersih = $total_penghasilan - $total_potongan;

        Gaji::create(array_merge($request->all(), [
            'total_penghasilan' => $total_penghasilan,
            'total_potongan' => $total_potongan,
            'gaji_bersih' => $gaji_bersih
        ]));

        return redirect()->route('gajis.index')
            ->with('success', 'Gaji berhasil ditambahkan.');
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
        $karyawans = Karyawan::latest()->get();
        $periodes = Periode::latest()->get();
        $gaji = Gaji::findOrFail($id);
        return view('gaji.edit', compact('gaji', 'karyawans', 'periodes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'gaji_pokok' => 'required|numeric',
            'lembur' => 'required|numeric',
            'pinjaman_karyawan' => 'required|numeric',
            'periode_id' => 'required|exists:periodes,id',
        ]);

        $total_penghasilan = $request->gaji_pokok + $request->lembur;
        $total_potongan = $request->pinjaman_karyawan;
        $gaji_bersih = $total_penghasilan - $total_potongan;

        $gaji = Gaji::findOrFail($id);
        $gaji->update(array_merge($request->all(), [
            'total_penghasilan' => $total_penghasilan,
            'total_potongan' => $total_potongan,
            'gaji_bersih' => $gaji_bersih
        ]));

        return redirect()->route('gajis.index')
            ->with('success', 'Gaji berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gaji = Gaji::findOrFail($id);
        $gaji->delete();

        return redirect()->route('gajis.index')
            ->with('success', 'Gaji berhasil dihapus.');
    }

    /**
     * Export gaji to CSV
     */
    public function export(Request $request)
    {
        $query = Gaji::query();

        // Search by karyawan nama
        if ($request->filled('search')) {
            $query->whereHas('karyawan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by periode
        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        $gajis = $query->latest()->get();

        // Create CSV header
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="slip_gaji_' . now()->format('Y-m-d_His') . '.csv"',
        ];

        // Create CSV data
        $columns = ['No', 'Nama', 'Gaji Pokok', 'Lembur', 'Total Penghasilan', 'Pinjaman', 'Gaji Bersih'];

        $callback = function () use ($gajis, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');

            foreach ($gajis as $key => $gaji) {
                fputcsv($file, [
                    $key + 1,
                    $gaji->karyawan->nama,
                    $gaji->gaji_pokok,
                    $gaji->lembur,
                    $gaji->total_penghasilan,
                    $gaji->pinjaman_karyawan,
                    $gaji->gaji_bersih,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show printable slip gaji to a different page
     */
    public function print(string $id)
    {
        $gaji = Gaji::with('karyawan', 'periode')->findOrFail($id);

        return view('gaji.print', compact('gaji'));
    }
}
