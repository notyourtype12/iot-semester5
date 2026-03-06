<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PythonController extends Controller
{
   public function run()
{
    $pythonExe = "C:\\laragon\\www\\PCV\\venv\\Scripts\\python.exe";
    $mainPy    = "C:\\laragon\\www\\PCV\\main.py";

    $cmd = "\"$pythonExe\" \"$mainPy\"";

    // ✅ JALANKAN DI BACKGROUND TANPA MEMBLOCK WEB
    pclose(popen("start /MIN \"\" $cmd", "r"));

    return response()->json([
        'status' => 'ok',
        'message' => 'Python sorting berjalan di background'
    ]);
}


    public function stop()
    {
    exec("taskkill /F /IM python.exe /T > NUL 2>&1");
    exec("taskkill /F /IM pythonw.exe /T > NUL 2>&1");

    return response()->json([
        "status"  => "stopped",
        "message" => "Semua proses Python dihentikan"
    ]);
    }
}
