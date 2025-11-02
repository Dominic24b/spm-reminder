@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <div class="text-center mb-4">
    <h5>Progress</h5>
    <div class="progress" style="height: 20px;">
      <div class="progress-bar bg-success" role="progressbar" style="width: 66%;">66%</div>
    </div>
  </div>

  <h4 class="text-center mb-4 fw-bold">Buat SPM {{ ucfirst(str_replace('_', ' ', $type)) }}</h4>
  <p class="text-center text-muted mb-5">
    Isi detail SPM sesuai dengan tipe yang dipilih.
  </p>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <form action="{{ route('spm.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- SPM Details -->
        <div class="card shadow-lg mb-4">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail SPM</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="title" class="form-label">Judul SPM <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="type" class="form-label">Tipe SPM</label>
                <input type="text" class="form-control" id="type" value="{{ ucfirst(str_replace('_', ' ', $type)) }}" readonly>
                <input type="hidden" name="type" value="{{ $type }}">
              </div>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
              <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="end_date" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="end_date" name="end_date" required>
              </div>
            </div>

            <div class="mb-3">
              <label for="budget" class="form-label">Anggaran (Rp) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="budget" name="budget" min="0" required>
            </div>
          </div>
        </div>

        <!-- Target Beneficiaries -->
        <div class="card shadow-lg mb-4">
          <div class="card-header bg-success text-white">
            <h5 class="mb-0">Target Penerima Manfaat</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="target_count" class="form-label">Jumlah Target <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="target_count" name="target_count" min="1" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="location" name="location" required>
              </div>
            </div>

            <div class="mb-3">
              <label for="target_description" class="form-label">Deskripsi Target</label>
              <textarea class="form-control" id="target_description" name="target_description" rows="3"></textarea>
            </div>
          </div>
        </div>

        <!-- Implementation Plan -->
        <div class="card shadow-lg mb-4">
          <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Rencana Pelaksanaan</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="implementation_plan" class="form-label">Rencana Pelaksanaan <span class="text-danger">*</span></label>
              <textarea class="form-control" id="implementation_plan" name="implementation_plan" rows="4" required></textarea>
            </div>

            <div class="mb-3">
              <label for="responsible_party" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="responsible_party" name="responsible_party" required>
            </div>
          </div>
        </div>

        <!-- Documents Upload -->
        <div class="card shadow-lg mb-4">
          <div class="card-header bg-info text-white">
            <h5 class="mb-0">Dokumen Pendukung</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="documents" class="form-label">Upload Dokumen (PDF, DOC, DOCX, JPG, PNG)</label>
              <input type="file" class="form-control" id="documents" name="documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.png">
              <div class="form-text">Maksimal 5 file, ukuran maksimal 10MB per file</div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between">
          <a href="{{ route('select-type') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            Simpan & Lanjutkan <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
