@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <div class="text-center mb-4">
    <h5>Progress</h5>
    <div class="progress" style="height: 20px;">
      <div class="progress-bar bg-success" role="progressbar" style="width: 33%;">33%</div>
    </div>
  </div>

  <h4 class="text-center mb-4 fw-bold">Pilih Tipe SPM</h4>
  <p class="text-center text-muted mb-5">
    Tentukan tipe Standar Pelayanan Minimum sesuai bidang urusan pemerintahan.
  </p>

  <div class="row row-cols-1 row-cols-md-2 g-4">
    <!-- Pendidikan -->
    <div class="col">
      <div class="card shadow-lg h-100 text-center p-3 border-0 rounded-4">
        <i class="bi bi-book fs-1 text-primary"></i>
        <h5 class="mt-3">SPM Pendidikan</h5>
        <p>Pelayanan dasar pendidikan (PAUD, SD, SMP, dan kesetaraan pendidikan dasar).</p>
        <a href="{{ route('spm.create', ['type' => 'pendidikan']) }}" class="btn btn-outline-primary mt-auto">
          Pilih tipe ini <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Kesehatan -->
    <div class="col">
      <div class="card shadow-lg h-100 text-center p-3 border-0 rounded-4">
        <i class="bi bi-heart-pulse fs-1 text-danger"></i>
        <h5 class="mt-3">SPM Kesehatan</h5>
        <p>Pelayanan kesehatan dasar, penanganan gizi buruk, imunisasi, dan kondisi darurat.</p>
        <a href="{{ route('spm.create', ['type' => 'kesehatan']) }}" class="btn btn-outline-danger mt-auto">
          Pilih tipe ini <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Pekerjaan Umum -->
    <div class="col">
      <div class="card shadow-lg h-100 text-center p-3 border-0 rounded-4">
        <i class="bi bi-building fs-1 text-warning"></i>
        <h5 class="mt-3">SPM Pekerjaan Umum</h5>
        <p>Pelayanan infrastruktur dasar seperti air minum, sanitasi, jalan, dan drainase.</p>
        <a href="{{ route('spm.create', ['type' => 'pekerjaan_umum']) }}" class="btn btn-outline-warning mt-auto">
          Pilih tipe ini <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Sosial -->
    <div class="col">
      <div class="card shadow-lg h-100 text-center p-3 border-0 rounded-4">
        <i class="bi bi-people fs-1 text-success"></i>
        <h5 class="mt-3">SPM Sosial</h5>
        <p>Pelayanan sosial dasar bagi masyarakat rentan: lansia, disabilitas, dan anak terlantar.</p>
        <a href="{{ route('spm.create', ['type' => 'sosial']) }}" class="btn btn-outline-success mt-auto">
          Pilih tipe ini <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Perumahan Rakyat -->
    <div class="col">
      <div class="card shadow-lg h-100 text-center p-3 border-0 rounded-4">
        <i class="bi bi-house-door fs-1 text-info"></i>
        <h5 class="mt-3">SPM Perumahan Rakyat</h5>
        <p>Pelayanan dasar penyediaan rumah layak huni dan permukiman yang sehat.</p>
        <a href="{{ route('spm.create', ['type' => 'perumahan']) }}" class="btn btn-outline-info mt-auto">
          Pilih tipe ini <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Ketenteraman & Ketertiban -->
    <div class="col">
      <div class="card shadow-lg h-100 text-center p-3 border-0 rounded-4">
        <i class="bi bi-shield-check fs-1 text-secondary"></i>
        <h5 class="mt-3">SPM Ketenteraman & Ketertiban</h5>
        <p>Pelayanan dasar perlindungan masyarakat, keamanan, dan penanggulangan bencana.</p>
        <a href="{{ route('spm.create', ['type' => 'ketertiban']) }}" class="btn btn-outline-secondary mt-auto">
          Pilih tipe ini <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
