<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    // Kolom sesuai $fillable model Mesin (tabel: mesin, tanpa timestamps)
    private function rules(bool $update = false): array
    {
        $req = $update ? 'sometimes' : 'required';

        return [
            'nama'      => "$req|string|max:100",
            'merek'     => "nullable|string|max:100",
            'kapasitas' => "nullable|numeric|min:0",
            'status'    => "$req|string|max:50",
        ];
    }

    public function index()
    {
        return response()->json([
            'status' => true,
            'data'   => Mesin::orderBy('id')->get(),
        ]);
    }

    public function show(Mesin $mesin)
    {
        return response()->json([
            'status' => true,
            'data'   => $mesin,
        ]);
    }

    public function store(Request $request)
    {
        $mesin = Mesin::create($request->validate($this->rules()));

        return response()->json([
            'status'  => true,
            'message' => 'Mesin berhasil ditambahkan',
            'data'    => $mesin,
        ], 201);
    }

    public function update(Request $request, Mesin $mesin)
    {
        $mesin->update($request->validate($this->rules(true)));

        return response()->json([
            'status'  => true,
            'message' => 'Mesin berhasil diperbarui',
            'data'    => $mesin,
        ]);
    }

    public function destroy(Mesin $mesin)
    {
        $mesin->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Mesin berhasil dihapus',
        ]);
    }
}
