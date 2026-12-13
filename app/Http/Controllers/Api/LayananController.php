<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Kolom sesuai $fillable model Layanan (tabel: layanan, PK: id_layanan)
    private function rules(bool $update = false): array
    {
        $req = $update ? 'sometimes' : 'required';

        return [
            'kategori'     => "$req|string|max:100",
            'nama_layanan' => "$req|string|max:100",
            'minimal_kg'   => "nullable|numeric|min:0",
        ];
    }

    // GET /api/layanan  -> sekaligus menampilkan tarif-nya
    public function index()
    {
        return response()->json([
            'status' => true,
            'data'   => Layanan::with('tarifs')->orderBy('id_layanan')->get(),
        ]);
    }

    public function show(Layanan $layanan)
    {
        return response()->json([
            'status' => true,
            'data'   => $layanan->load('tarifs'),
        ]);
    }

    public function store(Request $request)
    {
        $layanan = Layanan::create($request->validate($this->rules()));

        return response()->json([
            'status'  => true,
            'message' => 'Layanan berhasil ditambahkan',
            'data'    => $layanan,
        ], 201);
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($request->validate($this->rules(true)));

        return response()->json([
            'status'  => true,
            'message' => 'Layanan berhasil diperbarui',
            'data'    => $layanan,
        ]);
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Layanan berhasil dihapus',
        ]);
    }
}
