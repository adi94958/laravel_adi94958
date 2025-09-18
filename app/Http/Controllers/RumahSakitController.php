<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RumahSakit;
use Yajra\DataTables\Facades\DataTables;

class RumahSakitController extends Controller
{
    public function index()
    {
        return view('rumah_sakit.index');
    }

    public function datatable(Request $request)
    {
        $query = RumahSakit::query();

        return DataTables::of($query)
            ->addColumn('aksi', function ($rs) {
                $editUrl = route('rumah-sakit.edit', $rs->id);
                return '
                    <div class="btn-group">
                        <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm me-1" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button class="btn btn-outline-danger btn-sm btn-delete-rs" data-id="' . $rs->id . '" title="Hapus">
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
        return view('rumah_sakit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat'           => 'required|string',
            'email'            => 'required|email|max:255',
            'telepon'          => 'required|string|max:20',
        ]);

        RumahSakit::create($validated);

        return redirect()->route('rumah-sakit.index')->with('success', 'Data rumah sakit berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        return view('rumah_sakit.edit', compact('rumahSakit'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat'           => 'required|string',
            'email'            => 'required|email|max:255',
            'telepon'          => 'required|string|max:20',
        ]);

        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->update($validated);

        return redirect()->route('rumah-sakit.index')->with('success', 'Data rumah sakit berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        $rumahSakit->delete();

        return response()->json(['success' => true]);
    }
}
