<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;

class HistoryController extends Controller
{

   public function index(Request $request)
{
    $query = History::query();

    if ($request->filled('grade')) {
        $query->where('grade', $request->grade);
    }

    if ($request->filled('tanggal')) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    $histories = $query->orderByDesc('tanggal')->get();

    foreach ($histories as $item) {
        $item->foto_url = asset('storage/foto/' . $item->foto); 
    }

    return view('history.history', compact('histories'));
}

   public function store(Request $request)
{
    // Validasi dari Python
    $request->validate([
        'grade'   => 'required|string',
        'akurasi' => 'nullable|string',   // dari Python: "95.23"
        'bobot'   => 'nullable|numeric',  // dari Python: "123.45"
        'image'   => 'required|image|mimes:jpg,jpeg,png'
    ]);

    $path = null;

    // SIMPAN FOTO KE STORAGE
    if ($request->hasFile('image')) {
        // nama file unik
        $ext      = $request->file('image')->extension();
        $filename = 'tomat_' . now()->format('Ymd_His_u') . '.' . $ext;

        // simpan di storage/app/public/sorting/...
        $path = $request->file('image')->storeAs(
            'sorting',   // folder
            $filename,
            'public'     // disk 'public'
        );
    }

    // Generate ID otomatis
    $last = History::orderBy('id_history', 'desc')->first();
    if (!$last) {
        $newId = 'TMT001';
    } else {
        $number = intval(substr($last->id_history, 3)) + 1;
        $newId = 'TMT' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    // Insert ke DB (pakai kolom sesuai model)
    $history = History::create([
        'id_history' => $newId,
        'tanggal'    => now(),
        'grade'      => $request->grade,
        'akurasi'    => $request->akurasi, // confidence dari Python → akurasi
        'bobot'      => $request->bobot,
        'foto'       => $path,             // <- SIMPAN PATH FOTO DI SINI
    ]);

    return response()->json([
        'status'   => 'ok',
        'message'  => 'Data sorting tersimpan',
        'data'     => $history,
        'foto_url' => $path ? asset('storage/'.$path) : null,
    ], 201);
}



   public function destroy($id_history)
{
    $history = History::where('id_history', $id_history)->first();
    if (!$history) {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan.'
        ], 404);
    }

    $history->delete();

    return response()->json([
        'success' => true,
        'message' => 'Data berhasil dihapus.'
    ]);
}
    


}
