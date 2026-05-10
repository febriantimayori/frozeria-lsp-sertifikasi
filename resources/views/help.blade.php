@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-body">

        <h5 class="fw-bold mb-4">
            Panduan Penggunaan Sistem
        </h5>

        <div class="border rounded p-3 mb-3">

            <h6 class="fw-bold">
                Cara menambah barang baru
            </h6>

            <ol class="small text-muted mb-0">
                <li>Buka halaman Dashboard.</li>
                <li>
                    Tambahkan foto barang, kategori,
                    stok, harga, dan informasi lainnya.
                </li>
                <li>
                    Klik tombol Simpan Barang.
                </li>
            </ol>

        </div>

        <div class="border rounded p-3 mb-3">

            <h6 class="fw-bold">
                Cara update stok barang masuk
            </h6>

            <ol class="small text-muted mb-0">
                <li>Cari barang melalui dashboard.</li>
                <li>Klik tombol Edit.</li>
                <li>Ubah jumlah stok sesuai kondisi terbaru.</li>
            </ol>

        </div>

        <div class="border rounded p-3 mb-4">

            <h6 class="fw-bold">
                Cara mengelola kategori
            </h6>

            <ol class="small text-muted mb-0">
                <li>Buka menu kategori.</li>
                <li>Tambah, edit, atau hapus kategori.</li>
                <li>
                    Menghapus kategori akan menghapus
                    seluruh barang terkait.
                </li>
            </ol>

        </div>

        <div class="alert alert-light border">

            <strong>Informasi Pengembang</strong>

            <hr>

            <table class="table table-borderless mb-0">

                <tr>
                    <td width="180">Nama</td>
                    <td>: NAMA KAMU</td>
                </tr>

                <tr>
                    <td>NIM</td>
                    <td>: 123456789</td>
                </tr>

                <tr>
                    <td>Kelas</td>
                    <td>: XII RPL</td>
                </tr>

                <tr>
                    <td>Alamat</td>
                    <td>: Alamat kamu</td>
                </tr>

                <tr>
                    <td>No. Telepon</td>
                    <td>: 08xxxxxxxxxx</td>
                </tr>

                <tr>
                    <td>Email</td>
                    <td>: email@gmail.com</td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection