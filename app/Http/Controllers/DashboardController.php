<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;

class DashboardController extends Controller
{
   public function index()
{
    $total = History::count();
    $a = History::where('grade', 'Grade A')->count();
    $b = History::where('grade', 'Grade B')->count();
    $c = History::where('grade', 'Grade C')->count();

    return view('dashboard', compact('total', 'a', 'b', 'c'));
}

public function realtimeTotal()
{
    return response()->json([
        'total' => History::count(),
        'a'     => History::where('grade', 'Grade A')->count(),
        'b'     => History::where('grade', 'Grade B')->count(),
        'c'     => History::where('grade', 'Grade C')->count(),
    ]);
}


}
