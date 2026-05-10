@extends('layouts.main')

@section('content')

<div class="card card-custom p-5">

    <h2 class="mb-4">Edit Laundry</h2>

    <form action="/laundry/{{ $laundry->id }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Pelanggan</label>

            <input type="text"
                   name="nama_pelanggan"
                   class="form-control"
                   value="{{ $laundry->nama_pelanggan }}">
        </div>

        <div class="mb-3">
            <label>Jenis Layanan</label>

            <select name="jenis_layanan"
                    class="form-select">

                <option {{ $laundry->jenis_layanan == 'Cuci Kering' ? 'selected' : '' }}>
                    Cuci Kering
                </option>

                <option {{ $laundry->jenis_layanan == 'Setrika' ? 'selected' : '' }}>
                    Setrika
                </option>

                <option {{ $laundry->jenis_layanan == 'Cuci & Setrika' ? 'selected' : '' }}>
                    Cuci & Setrika
                </option>

                <option {{ $laundry->jenis_layanan == 'Cuci Kilat' ? 'selected' : '' }}>
                    Cuci Kilat
                </option>

            </select>
        </div>

        <div class="mb-3">
            <label>Berat</label>

            <input type="number"
                   step="0.1"
                   name="berat"
                   class="form-control"
                   value="{{ $laundry->berat }}">
        </div>

        <div class="mb-3">
            <label>Harga</label>

            <input type="number"
                   name="harga"
                   class="form-control"
                   value="{{ $laundry->harga }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>

            <input type="date"
                   name="tanggal_masuk"
                   class="form-control"
                   value="{{ $laundry->tanggal_masuk }}">
        </div>

        <div class="form-check mb-4">

            <input type="checkbox"
                   name="sudah_diambil"
                   class="form-check-input"
                   {{ $laundry->sudah_diambil ? 'checked' : '' }}>

            <label class="form-check-label">
                Sudah Diambil
            </label>

        </div>

        <button class="btn btn-custom">
            Update
        </button>

        <a href="/laundry"
           class="btn btn-secondary">

           Kembali

        </a>

    </form>

</div>

@endsection