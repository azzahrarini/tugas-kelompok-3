@extends('layouts.main')

@section('content')

<div class="card card-custom p-5">

    <h2 class="mb-4">Tambah Laundry</h2>

    <form action="/laundry" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Pelanggan</label>

            <input type="text"
                   name="nama_pelanggan"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Jenis Layanan</label>

            <select name="jenis_layanan"
                    class="form-select">

                <option>Cuci Kering</option>
                <option>Setrika</option>
                <option>Cuci & Setrika</option>
                <option>Cuci Kilat</option>

            </select>
        </div>

        <div class="mb-3">
            <label>Berat</label>

            <input type="number"
                   step="0.1"
                   name="berat"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga</label>

            <input type="number"
                   name="harga"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>

            <input type="date"
                   name="tanggal_masuk"
                   class="form-control">
        </div>

        <div class="form-check mb-4">

            <input type="checkbox"
                   name="sudah_diambil"
                   class="form-check-input">

            <label class="form-check-label">
                Sudah Diambil
            </label>

        </div>

        <button class="btn btn-custom">
            Simpan
        </button>

        <a href="/laundry"
           class="btn btn-secondary">

           Kembali

        </a>

    </form>

</div>

@endsection