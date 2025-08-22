<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kelas; 

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $perPage = $request->query('per_page', 10);

        // Ambil user dengan relasi kelas
        $query = User::with('kelas');

        // Filter jika ada pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('kelas', function($kelasQuery) use ($search) {
                      $kelasQuery->where('nama_kelas', 'like', "%{$search}%");
                  });
            });
        }

        // Pagination
        $users = $query->paginate($perPage);

        // Format data sesuai yang diinginkan
        $formattedData = $users->map(function($user) {
            return [
                'id' => $user->id,
                'kelas' => $user->kelas ? [
                    'id' => $user->kelas->id,
                    'nama_kelas' => $user->kelas->nama_kelas,
                    'deskripsi' => $user->kelas->deskripsi
                ] : null
            ];
        });

        return response()->json([
            'data' => [
                'data' => $formattedData,
                'pagination' => [
                    'total' => $users->total(),
                    'per_page' => $users->perPage(),
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem(),
                ]
            ]
        ]);
    }

    public function show($id)
    {
        $user = User::with('kelas')->find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $formatted = [
            'id' => $user->id,
            'kelas' => $user->kelas ? [
                'id' => $user->kelas->id,
                'nama_kelas' => $user->kelas->nama_kelas,
                'deskripsi' => $user->kelas->deskripsi
            ] : null
        ];

        return response()->json([
            'data' => $formatted
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|max:100',
            'deskripsi' => 'nullable|max:255',
            'user_id' => 'required|exists:users,id'
        ]);

        $kelas = new Kelas();
        $kelas->nama_kelas = $request->nama_kelas;
        $kelas->deskripsi = $request->deskripsi;
        $kelas->user_id = $request->user_id;
        $kelas->save();

        return response()->json([
            'message' => 'Kelas berhasil ditambahkan',
            'data' => $kelas
        ]);
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Kelas tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_kelas' => 'required|max:100',
            'deskripsi' => 'nullable|max:255',
            'user_id' => 'nullable|exists:users,id' // tambahkan jika user_id boleh diupdate
        ]);

        // Update manual supaya user_id tidak ke-reset null
        $kelas->nama_kelas = $request->nama_kelas;
        $kelas->deskripsi = $request->deskripsi;

        // Kalau user_id dikirim, baru update
        if ($request->has('user_id')) {
            $kelas->user_id = $request->user_id;
        }

        $kelas->save();

        return response()->json([
            'message' => 'Kelas berhasil diupdate',
            'data' => $kelas
        ]);
    }

    public function destroy($id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return response()->json(['message' => 'Kelas tidak ditemukan'], 404);
        }

        $kelas->delete();

        return response()->json([
            'message' => 'Kelas berhasil dihapus'
        ]);
    }
}
