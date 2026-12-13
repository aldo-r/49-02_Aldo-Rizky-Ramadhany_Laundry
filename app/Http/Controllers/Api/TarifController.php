<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    // Kolom sesuai $fillable model Tarif (tabel: tarif, PK: id_tarif)
    private function rules(bool $update = false): array
    {
        $req = $update ? 'sometimes' : 'required';

        return [
            // id_layanan tidak perlu dikirim, otomatis diisi dari URL /layanan/{layanan}/tarif
            'nama_paket'     => "$req|string|max:100",
            'harga'          => "$req|numeric|min:0",
            'estimasi_waktu' => "nullable|string|max:50",
        ];
    }

    // GET /api/layanan/{layanan}/tarif
    public function index(Layanan $layanan)
    {
        return response()->json([
            'status'  => true,
            'layanan' => $layanan->only(['id_layanan', 'kategori', 'nama_layanan']),
            'data'    => $layanan->tarifs()->get(),
        ]);
    }

    // POST /api/layanan/{layanan}/tarif  (admin)
    public function store(Request $request, Layanan $layanan)
    {
        $tarif = $layanan->tarifs()->create($request->validate($this->rules()));

        return response()->json([
            'status'  => true,
            'message' => 'Tarif berhasil ditambahkan',
            'data'    => $tarif,
        ], 201);
    }

    // GET /api/tarif/{tarif}
    public function show(Tarif $tarif)
    {
        return response()->json([
            'status' => true,
            'data'   => $tarif->load('layanan'),
        ]);
    }

    // PUT /api/tarif/{tarif}  (admin)
    public function update(Request $request, Tarif $tarif)
    {
        $tarif->update($request->validate($this->rules(true)));

        return response()->json([
            'status'  => true,
            'message' => 'Tarif berhasil diperbarui',
            'data'    => $tarif,
        ]);
    }

    // DELETE /api/tarif/{tarif}  (admin)
    public function destroy(Tarif $tarif)
    {
        $tarif->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Tarif berhasil dihapus',
        ]);
    }
}
