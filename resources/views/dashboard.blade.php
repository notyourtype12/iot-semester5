@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="section">
  <div class="section-header d-flex justify-content-between align-items-center">
    <h1>Dashboard</h1>

    <div class="text-end">
        <button id="runPythonBtn" class="btn btn-primary">
            <i class="fas fa-play"></i>  Jalankan Sorting Python
        </button>
        <button id="stopPythonBtn" class="btn btn-danger ml-2">
        <i class="fas fa-stop"></i> Stop Sorting
        </button>
        <div id="pythonStatus" class="mt-1 text-muted small"></div>
    </div>
</div>


  {{-- CARD KECIL: TOTAL SORTIR, A, B, C --}}
  <div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-primary">
          <i class="fas fa-tasks"></i> {{-- 🔹 Total Sortir --}}
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total Sortir</h4>
          </div>
          <div class="card-body" id="totalSortir">
            {{ $total }}
          </div>
        </div>
      </div>
    </div>

    {{-- GRADE A (Hijau) --}}
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-success">
          <i class="fas fa-apple-alt"></i> {{-- 🍅 Grade A --}}
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>A</h4>
          </div>
          <div class="card-body" id="totalA">
            {{ $a }}
          </div>
        </div>
      </div>
    </div>

    {{-- GRADE B (Kuning) --}}
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-warning">
          <i class="fas fa-apple-alt"></i> {{-- 🌱 Grade B --}}
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>B</h4>
          </div>
          <div class="card-body" id="totalB">
            {{ $b }}
          </div>
        </div>
      </div>
    </div>

    {{-- GRADE C (Merah) --}}
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-danger">
          <i class="fas fa-apple-alt"></i> {{-- 🍃 Grade C --}}
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>C</h4>
          </div>
          <div class="card-body" id="totalC">
            {{ $c }}
          </div>
        </div>
      </div>
    </div>                  
  </div>

  {{-- CARD BARU: KAMERA + HASIL SORTIR --}}
  <div class="row mb-4">
    {{-- KAMERA EKSTERNAL / WEBCAM --}}
    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
      <div class="card">
        <div class="card-header">
          <h4>Kamera Eksternal</h4>
        </div>
        <div class="card-body text-center">

          {{-- Wrapper biar tampil rapi gelap dengan rounded --}}
          <div class="border rounded shadow-sm p-2 d-inline-block bg-dark">
            <img 
                id="cameraFeed"
                src="http://127.0.0.1:5000/video_feed"
                style="
                  width:100%;
                  max-width:100%;
                  height:auto;
                  border-radius:8px;
                  background:#000;
                "
              >

          </div>

          <div class="mt-2">
            <small class="text-muted">Tampilan realtime dari kamera eksternal</small>
          </div>
        </div>
      </div>
    </div>

    {{-- PANEL HASIL SORTIR --}}
    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
      <div class="card">
        <div class="card-header">
          <h4>Hasil Sortir Tomat</h4>
        </div>
        <div class="card-body">
          <p class="mb-3">Hasil Sortir Tomat Realtime.</p>
          <ul class="list-unstyled">
            <li><i class="fas fa-arrows-alt text-success"></i> Akurasi: <strong>? %</strong></li>
            <li><i class="fas fa-weight-hanging text-info"></i> Berat Tomat: <strong>? gram</strong></li>
            <li><i class="fas fa-tag text-warning"></i> Tergolong Grade: <strong>?</strong></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

</section>
@endsection

@push('scripts')
<script>
let streamRetryInterval = null;

// ===========================
// ✅ FUNGSI START STREAM (AUTO RETRY)
// ===========================
function startStreamWithRetry() {
    const img = document.getElementById("cameraFeed");
    if (!img) return;

    // hentikan retry lama kalau ada
    if (streamRetryInterval) {
        clearInterval(streamRetryInterval);
        streamRetryInterval = null;
    }

    function tryLoadStream() {
        console.log("Coba koneksi ke stream...");

        img.src = "http://127.0.0.1:5000/video_feed?t=" + new Date().getTime();

        // kalau gagal load, akan kena onerror
        img.onerror = function () {
            console.log("Stream belum siap, retry 1 detik...");
        };
    }

    // coba pertama kali
    tryLoadStream();

    // retry tiap 1 detik sampai berhasil
    streamRetryInterval = setInterval(tryLoadStream, 1000);
}

// ✅ HENTIKAN STREAM
function stopStream() {
    const img = document.getElementById("cameraFeed");
    if (img) {
        img.src = "";
    }

    if (streamRetryInterval) {
        clearInterval(streamRetryInterval);
        streamRetryInterval = null;
    }
}

// ===========================
// ✅ AUTO PUTUS STREAM SAAT PINDAH HALAMAN
// ===========================
window.addEventListener("beforeunload", function () {
    stopStream();
});

// ===========================
// ✅ REALTIME TOTAL SORTIR
// ===========================
function loadRealtimeTotal() {
    fetch("/admin/realtime-total")
        .then(res => res.json())
        .then(data => {
            document.getElementById("totalSortir").innerText = data.total;
            document.getElementById("totalA").innerText = data.a;
            document.getElementById("totalB").innerText = data.b;
            document.getElementById("totalC").innerText = data.c;
        });
}
setInterval(loadRealtimeTotal, 2000);

// ===========================
// ✅ TOMBOL RUN PYTHON
// ===========================
document.getElementById("runPythonBtn").onclick = function () {
    fetch("/admin/run-python")
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            startStreamWithRetry(); // ✅ AUTO CONNECT STREAM
        });
};

// ===========================
// ✅ TOMBOL STOP PYTHON
// ===========================
document.getElementById("stopPythonBtn").onclick = function () {
    fetch("/admin/stop-python")
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            stopStream();
        });
};
</script>

@endpush
