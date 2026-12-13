<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deterjen;
use Illuminate\Http\Request;

class DeterjenController extends Controller
{
    // Kolom sesuai $fillable model Deterjen
    private function rules(bool $update = false): array
    {
        $req = $update ? 'sometimes' : 'required';

        return [
            'merek'             => "$req|string|max:100",
            'jenis'             => "$req|string|max:100",
            'supplier'          => "nullable|string|max:100",
            'tanggal_pembelian' => "nullable|date",
            'stok'              => "$req|integer|min:0",
        ];
    }

    // GET /api/deterjens
    public function index()
    {
        return response()->json([
            'status' => true,
            'data'   => Deterjen::latest()->get(),
        ]);
    }

    // GET /api/deterjens/{deterjen}
    public function show(Deterjen $deterjen)
    {
        return response()->json([
            'status' => true,
            'data'   => $deterjen,
        ]);
    }

    // POST /api/deterjens  (admin)
    public function store(Request $request)
    {
        $deterjen = Deterjen::create($request->validate($this->rules()));

        return response()->json([
            'status'  => true,
            'message' => 'Deterjen berhasil ditambahkan',
            'data'    => $deterjen,
        ], 201);
    }

    // PUT /api/deterjens/{deterjen}  (admin)
    public function update(Request $request, Deterjen $deterjen)
    {
        $deterjen->update($request->validate($this->rules(true)));

        return response()->json([
            'status'  => true,
            'message' => 'Deterjen berhasil diperbarui',
            'data'    => $deterjen,
        ]);
    }

    // DELETE /api/deterjens/{deterjen}  (admin)
    public function destroy(Deterjen $deterjen)
    {
        $deterjen->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Deterjen berhasil dihapus',
        ]);
    }
}
