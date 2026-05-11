@extends('layouts.app')

@section('title', 'Panduan Penggunaan')

@section('content')

<div class="pb-4">
    <h3 class="fw-bold mb-4 text-dark">Panduan Penggunaan Sistem</h3>

    <div class="form-card mb-3 help-card">
        <div class="card-body p-0">
            <h6 class="fw-bold mb-3">Cara menambah barang baru</h6>
            <div class="d-flex mb-2">
                <div class="me-3"><span class="help-step-badge">1</span></div>
                <p class="mb-0 text-muted">Buka halaman <strong>Dashboard</strong>, klik tombol <strong>+ Tambah Barang</strong> di kanan atas.</p>
            </div>
            <div class="d-flex mb-2">
                <div class="me-3"><span class="help-step-badge">2</span></div>
                <p class="mb-0 text-muted">Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</p>
            </div>
            <div class="d-flex">
                <div class="me-3"><span class="help-step-badge">3</span></div>
                <p class="mb-0 text-muted">Klik <strong>Simpan Barang</strong>. Barang akan muncul di daftar dashboard.</p>
            </div>
        </div>
    </div>

    <div class="form-card mb-3 help-card">
        <div class="card-body p-0">
            <h6 class="fw-bold mb-3">Cara update stok barang masuk</h6>
            <div class="d-flex mb-2">
                <div class="me-3"><span class="help-step-badge">1</span></div>
                <p class="mb-0 text-muted">Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</p>
            </div>
            <div class="d-flex mb-2">
                <div class="me-3"><span class="help-step-badge">2</span></div>
                <p class="mb-0 text-muted">Klik tombol <strong>Edit</strong> pada baris barang tersebut.</p>
            </div>
            <div class="d-flex">
                <div class="me-3"><span class="help-step-badge">3</span></div>
                <p class="mb-0 text-muted">Ubah nilai <strong>Jumlah stok</strong> sesuai kondisi saat ini, lalu klik <strong>Simpan Barang</strong>.</p>
            </div>
        </div>
    </div>

    <div class="form-card mb-3 help-card">
        <div class="card-body p-0">
            <h6 class="fw-bold mb-3">Cara mengelola kategori</h6>
            <div class="d-flex mb-2">
                <div class="me-3"><span class="help-step-badge">1</span></div>
                <p class="mb-0 text-muted">Buka halaman <strong>Kategori</strong> dari navigasi atas.</p>
            </div>
            <div class="d-flex mb-2">
                <div class="me-3"><span class="help-step-badge">2</span></div>
                <p class="mb-0 text-muted">Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</p>
            </div>
            <div class="d-flex">
                <div class="me-3"><span class="help-step-badge">3</span></div>
                <p class="mb-0 text-muted">Menghapus kategori tidak akan menghapus barang, barang akan menjadi tidak berkategori.</p>
            </div>
        </div>
    </div>

    <div class="form-card help-note mb-4">
        <div class="card-body p-0">
            <div class="d-flex align-items-center">
                <i data-lucide="clock" class="me-2"></i>
                <p class="mb-0 text-muted small">
                    Satuan barang diisi bebas sesuai kebutuhan — misalnya: <strong>pcs, pack, box, kg, liter,</strong> dan lain-lain.
                </p>
            </div>
        </div>
    </div>

    <div class="form-card help-profile mt-4">
        <div class="card-body p-0">
            <h6 class="fw-bold mb-4 text-dark">Informasi Pengembang Aplikasi</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="text-muted small d-block">Nama Lengkap</label>
                    <span class="fw-bold text-dark">Febrianti Mayori</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted small d-block">NIM</label>
                    <span class="fw-bold text-dark">2241720248</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted small d-block">Kelas</label>
                    <span class="fw-bold text-dark">TI - 4D</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted small d-block">Email</label>
                    <span class="fw-bold text-dark">febriantimayori@gmail.com</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted small d-block">Nomor Telepon</label>
                    <span class="fw-bold text-dark">08983853036</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted small d-block">Alamat</label>
                    <span class="fw-bold text-dark">Kabupaten Malang, Jawa Timur, Indonesia</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection