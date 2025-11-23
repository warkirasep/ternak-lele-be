<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\KolamService;

class KolamController extends Controller
{
    protected $kolamService;

    public function __construct(KolamService $kolamService)
    {
        $this->kolamService = $kolamService;
    }

    // Ambil semua kolam
    public function index()
    {
        // Query langsung di controller
        $kolam = $this->kolamService->all();

        return response()->json([
            'success' => true,
            'data' => $kolam
        ]);
    }

    // Create kolam baru
    public function store(Request $request)
    {
        // Validasi langsung di controller
        $validator = Validator::make($request->all(), [
            'nama' => 'required|min:3',
            'panjang' => 'required|numeric|min:1',
            'lebar' => 'required|numeric|min:1',
            'kedalaman' => 'required|numeric|min:1',
            'kapasitas' => 'required|integer|min:10',
            'peternak_id' => 'required|integer',
            'status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Simpan langsung tanpa service
        $kolam = new Kolam();
        $kolam->nama = $request->nama;
        $kolam->panjang = $request->panjang;
        $kolam->lebar = $request->lebar;
        $kolam->kedalaman = $request->kedalaman;
        $kolam->kapasitas = $request->kapasitas;
        $kolam->peternak_id = $request->peternak_id;
        $kolam->status = $request->status;
        $kolam->save();

        // Logic tambahan langsung di controller
        \Log::info("Kolam baru dibuat: {$kolam->nama} oleh user " . auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Kolam berhasil ditambahkan',
            'data' => $kolam
        ]);
    }

    // Detail kolam
    public function show($id)
    {
        $kolam = DB::table('kolams')
            ->leftJoin('peternaks', 'peternaks.id', '=', 'kolams.peternak_id')
            ->where('kolams.id', $id)
            ->select(
                'kolams.*',
                'peternaks.nama as nama_peternak'
            )
            ->first();

        if (!$kolam) {
            return response()->json([
                'success' => false,
                'message' => 'Kolam tidak ditemukan'
            ], 404);
        }

        // Hitung total ikan + pakan langsung di controller
        $kolam->total_ikan = DB::table('ikan')
            ->where('kolam_id', $id)
            ->sum('jumlah');

        $kolam->total_pakan = DB::table('pakan_logs')
            ->where('kolam_id', $id)
            ->sum('jumlah_pakan');

        return response()->json([
            'success' => true,
            'data' => $kolam
        ]);
    }

    // Update kolam
    public function update(Request $request, $id)
    {
        $kolam = Kolam::find($id);

        if (!$kolam) {
            return response()->json([
                'success' => false,
                'message' => 'Kolam tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'nullable|min:3',
            'panjang' => 'nullable|numeric|min:1',
            'lebar' => 'nullable|numeric|min:1',
            'kedalaman' => 'nullable|numeric|min:1',
            'kapasitas' => 'nullable|integer|min:10',
            'peternak_id' => 'nullable|integer',
            'status' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update satu-satu langsung di dalam controller (anti-SRP)
        if ($request->nama) $kolam->nama = $request->nama;
        if ($request->panjang) $kolam->panjang = $request->panjang;
        if ($request->lebar) $kolam->lebar = $request->lebar;
        if ($request->kedalaman) $kolam->kedalaman = $request->kedalaman;
        if ($request->kapasitas) $kolam->kapasitas = $request->kapasitas;
        if ($request->peternak_id) $kolam->peternak_id = $request->peternak_id;
        if ($request->status !== null) $kolam->status = $request->status;

        $kolam->save();

        // Tambahan: misal hitung ulang kapasitas optimal
        $kolam->kapasitas_optimal = ($kolam->panjang * $kolam->lebar * $kolam->kedalaman) / 50;

        return response()->json([
            'success' => true,
            'message' => 'Kolam berhasil diperbarui',
            'data' => $kolam
        ]);
    }

    // Hapus kolam
    public function destroy($id)
    {
        $kolam = Kolam::find($id);

        if (!$kolam) {
            return response()->json([
                'success' => false,
                'message' => 'Kolam tidak ditemukan'
            ], 404);
        }

        $kolam->delete();

        \Log::warning("Kolam {$kolam->nama} dihapus oleh user " . auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Kolam berhasil dihapus'
        ]);
    }
}