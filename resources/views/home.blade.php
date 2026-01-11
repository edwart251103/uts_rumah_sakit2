@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<div class="py-5 mb-5 text-center"
     style="background: linear-gradient(135deg, #7c3aed, #db2777); color:white;">
  <div class="container">
    <h1 class="fw-bold mb-2">SISTEM PENERIMAAN SISWA BARU</h1>
    <h4 class="fw-light mb-3">SMK JAYA PEKANBARU</h4>
    <p class="mb-4">Tahun Ajaran 2025 / 2026</p>
    <button class="btn btn-light fw-bold px-4 py-2 rounded-pill shadow">
      Daftar Sekarang
    </button>
  </div>
</div>

<div class="container">

  {{-- INFORMASI SEKOLAH --}}
  <div class="card shadow-lg mb-5 border-0">
    <div class="card-header text-white text-center"
         style="background: linear-gradient(135deg, #8b5cf6, #ec4899);">
      <h5 class="mb-0">📘 Informasi Sekolah</h5>
    </div>
    <div class="card-body row text-center text-md-start">
      <div class="col-md-6 mb-3 mb-md-0">
        <p><b>Nama Sekolah</b><br>SMK Jaya Pekanbaru</p>
        <p><b>Alamat</b><br>Jl. Pendidikan No.10 Pekanbaru</p>
      </div>
      <div class="col-md-6">
        <p><b>Tahun Ajaran</b><br>2025 / 2026</p>
        <p><b>Kontak Panitia</b><br>0812-xxxx-xxxx</p>
      </div>
    </div>
  </div>

  {{-- MENU UTAMA --}}
  <h4 class="text-center fw-bold mb-4"
      style="color:#7c3aed;">Menu Utama</h4>

  <div class="row g-4 mb-5 text-center">

    {{-- PENDAFTARAN --}}
    <div class="col-md-3">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body py-4">
          <h2 class="mb-3">📝</h2>
          <h6 class="fw-bold">Pendaftaran</h6>
          <p class="text-muted small">Formulir calon siswa baru</p>
          <button class="btn btn-outline-dark w-100 rounded-pill">
            Daftar
          </button>
        </div>
      </div>
    </div>

    {{-- UPLOAD --}}
    <div class="col-md-3">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body py-4">
          <h2 class="mb-3">📂</h2>
          <h6 class="fw-bold">Upload Berkas</h6>
          <p class="text-muted small">Ijazah, SKL, Raport</p>
          <button class="btn btn-outline-secondary w-100 rounded-pill">
            Upload
          </button>
        </div>
      </div>
    </div>

    {{-- PENGUMUMAN --}}
    <div class="col-md-3">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body py-4">
          <h2 class="mb-3">📢</h2>
          <h6 class="fw-bold">Pengumuman</h6>
          <p class="text-muted small">Hasil seleksi siswa</p>
          <button class="btn btn-outline-warning w-100 rounded-pill">
            Lihat
          </button>
        </div>
      </div>
    </div>

    {{-- ADMIN --}}
    <div class="col-md-3">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body py-4">
          <h2 class="mb-3">🔐</h2>
          <h6 class="fw-bold">Admin</h6>
          <p class="text-muted small">Login pengelola PSB</p>
          <button class="btn btn-outline-danger w-100 rounded-pill">
            Login
          </button>
        </div>
      </div>
    </div>

  </div>

</div>

{{-- FOOTER --}}
<footer class="text-white text-center py-3"
        style="background: linear-gradient(135deg, #312e81, #831843);">
  <small>
    © 2025 SMK Jaya Pekanbaru | Sistem Penerimaan Siswa Baru
  </small>
</footer>

@endsection


