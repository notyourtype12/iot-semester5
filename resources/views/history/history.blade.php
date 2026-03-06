@extends('layouts.app')

@section('title', 'Riwayat Sortir')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>History </h1>
    </div>
    <div class="section-body">
        <h2 class="section-title">Daftar Hasil Penyortiran Tomat</h2>
        <p class="section-lead">
            Halaman ini menampilkan semua riwayat hasil buah tomat yang telah disortir oleh sistem.
        </p>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Riwayat Sortir</h4>

                        {{-- Dropdown Filter Grade --}}
                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="filterDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="filterDropdown" style="min-width: 180px;">
                                  <label class="dropdown-item mb-0">
                                    <input type="radio" name="gradeFilter" value="" class="mr-2" checked> Semua
                                </label>
                                <label class="dropdown-item mb-1">
                                    <input type="radio" name="gradeFilter" value="A" class="mr-2"> Grade A
                                </label>
                                <label class="dropdown-item mb-1">
                                    <input type="radio" name="gradeFilter" value="B" class="mr-2"> Grade B
                                </label>
                                <label class="dropdown-item mb-1">
                                    <input type="radio" name="gradeFilter" value="C" class="mr-2"> Grade C
                                </label>
                                <div class="dropdown-divider"></div>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 pb-3">
                        <div class="d-flex align-items-center">
                            <label for="filterDate" class="mr-2 mb-0 font-weight-bold">Filter Tanggal:</label>
                            <input type="date" id="filterDate" class="form-control form-control-sm" style="width: 200px;">
                        </div>
                    </div>

                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-striped" id="activityTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Grade</th>
                                        <th>Bobot</th>
                                        <th>Akurasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($histories as $index => $item)
                                        <tr data-id="{{ $item->id_history }}"
                                            data-date="{{ $item->tanggal }}"
                                            data-grade="{{ $item->grade }}"
                                            data-photo="{{ asset('storage/' . $item->foto) }}"
                                            data-bobot="{{ $item->bobot }}"
                                            data-akurasi="{{ $item->akurasi }}">
                                            
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->tanggal }}</td>
                                            <td><span class="badge {{ $item->badge_class }}">{{ $item->grade }}</span></td>
                                            <td>{{ $item->bobot }} gram</td>
                                            <td>{{ $item->akurasi }} %</td>
                                            <td>
                                                <button class="btn btn-sm btn-info btn-detail">
                                                    <i class="fas fa-eye"></i> Detail
                                                </button>

                                                <button class="btn btn-sm btn-danger btn-delete"
                                                        data-id="{{ $item->id_history }}">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Belum ada data riwayat sortir.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="detailModalLabel">Detail Tomat</h5>
          </div>
          <div class="modal-body text-center">
              <img id="detailPhoto" src="" alt="Foto Tomat"
                   class="img-fluid rounded shadow mb-3"
                   style="max-height: 260px; border: 3px solid #e3e3e3; object-fit: cover;">

              <table class="table table-borderless text-left mb-0">
                  <tr>
                      <th width="30%">Tanggal</th>
                      <td id="detailTanggal"></td>
                  </tr>
                  <tr>
                      <th>Grade</th>
                      <td id="detailGrade"></td>
                  </tr>
                  <tr>
                      <th>Bobot</th>
                      <td id="detailBobot"></td>
                  </tr>
                  <tr>
                      <th>Akurasi</th>
                      <td id="detailAkurasi"></td>
                  </tr>
              </table>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
      </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('filterDate');
    const rows = document.querySelectorAll('#activityTable tbody tr');

    // === FILTER FUNGSIONAL ===
    function filterTable() {
        const selectedDate = dateInput.value;
        const selectedGrade = document.querySelector('input[name="gradeFilter"]:checked')?.value || "";

        rows.forEach(row => {
            const rowDate = row.getAttribute('data-date');
            const rowGrade = row.getAttribute('data-grade');
            const matchDate = !selectedDate || rowDate.includes(selectedDate);
            const matchGrade = !selectedGrade || rowGrade === selectedGrade;
            row.style.display = (matchDate && matchGrade) ? '' : 'none';
        });
    }

    // Event filter
    dateInput.addEventListener('change', filterTable);
    document.querySelectorAll('input[name="gradeFilter"]').forEach(radio => {
        radio.addEventListener('change', filterTable);
    });

    // === DETAIL MODAL ===
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            document.getElementById('detailPhoto').src = row.dataset.photo;
            document.getElementById('detailTanggal').textContent = row.dataset.date;
            document.getElementById('detailGrade').textContent = row.dataset.grade;
            document.getElementById('detailBobot').textContent = row.dataset.bobot;
            document.getElementById('detailAkurasi').textContent = row.dataset.akurasi;
            $('#detailModal').modal('show');
        });
    });

    // === HAPUS DATA ===
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const id_history = this.dataset.id;
            const url = `/history/${id_history}/delete`;

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(url, {
                        method: 'GET',
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-success alert-dismissible fade show shadow-lg';
                            alertDiv.style.cssText = `
                                width: 500px;
                                margin-left: auto;
                                animation: slideInRight 0.4s ease;
                                pointer-events: all;
                            `;
                            alertDiv.innerHTML = `
                                <strong></strong> ${data.message}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            `;
                            document.getElementById('alertContainer').appendChild(alertDiv);
                            button.closest('tr').remove();
                            setTimeout(() => {
                                alertDiv.remove();
                            }, 3000);
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error!', 'Tidak dapat terhubung ke server.', 'error');
                    });
                }
            });
        });
    });
});
</script>

<div id="alertContainer" 
     class="position-fixed" 
     style="top: 30px; right: 300px; z-index: 2000; max-width: 250px; width: 100%; pointer-events: none;">
</div>
@endsection
