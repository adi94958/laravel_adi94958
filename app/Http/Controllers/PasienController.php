<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\RumahSakit;
use Yajra\DataTables\Facades\DataTables;

class PasienController extends Controller
{
    public function index()
    {
        $rumahSakits = RumahSakit::all();
        return view('pasien.index', compact('rumahSakits'));
    }

    public function datatable(Request $request)
    {
        $query = Pasien::with('rumahSakit')
            ->when($request->filled('rumah_sakit_id'), function ($q) use ($request) {
                $q->where('rumah_sakit_id', $request->rumah_sakit_id);
            })
            ->select('pasiens.*');

        return DataTables::of($query)
            ->addColumn('rumah_sakit', function ($p) {
                return $p->rumahSakit->nama_rumah_sakit ?? '-';
            })
            ->addColumn('aksi', function ($p) {
                $editUrl = route('pasien.edit', $p->id);
                return '
                    <div class="btn-group">
                        <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm me-1" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button class="btn btn-outline-danger btn-sm btn-delete" data-id="' . $p->id . '" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['aksi'])
            ->toJson();
    }

    public function create()
    {
        $rumahSakits = RumahSakit::all();
        return view('pasien.create', compact('rumahSakits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien'     => 'required|string|max:255',
            'alamat'          => 'required|string',
            'no_telpon'       => 'required|string|max:20',
            'rumah_sakit_id'  => 'required|exists:rumah_sakits,id',
        ]);

        Pasien::create($validated);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        $rumahSakits = RumahSakit::all();

        return view('pasien.edit', compact('pasien', 'rumahSakits'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_pasien'     => 'required|string|max:255',
            'alamat'          => 'required|string',
            'no_telpon'       => 'required|string|max:20',
            'rumah_sakit_id'  => 'required|exists:rumah_sakits,id',
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($validated);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return response()->json(['success' => true]);
    }
}
