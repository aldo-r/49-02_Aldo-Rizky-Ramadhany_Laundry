<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // Kolom sesuai $fillable model Pelanggan (tabel: datapelanggan, PK: id_pelanggan)
    private function rules(bool $update = false): array
    {
        $req = $update ? 'sometimes' : 'required';

        return [
            'nama'    => "$req|string|max:100",
            'alamat'  => "nullable|string|max:255",
            'notelp'  => "$req|string|max:20",
            'catatan' => "nullable|string",
        ];
    }

    public function index()
    {
        return response()->json([
            'status' => true,
            'data'   => Pelanggan::orderBy('id_pelanggan')->get(),
        ]);
    }

    public function show(Pelanggan $pelanggan)
    {
        return response()->json([
            'status' => true,
            'data'   => $pelanggan,
        ]);
    }

    public function store(Request $request)
    {
        $pelanggan = Pelanggan::create($request->validate($this->rules()));

        return response()->json([
            'status'  => true,
            'message' => 'Pelanggan berhasil ditambahkan',
            'data'    => $pelanggan,
        ], 201);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($request->validate($this->rules(true)));

        return response()->json([
            'status'  => true,
            'message' => 'Pelanggan berhasil diperbarui',
            'data'    => $pelanggan,
        ]);
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Pelanggan berhasil dihapus',
        ]);
    }
}
