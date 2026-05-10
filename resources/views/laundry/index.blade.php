@extends('layouts.main')

@section('content')

<div class="hero text-center">
    <h1>Laundry Management System</h1>
    <p>Kelola data laundry modern dan cepat</p>
</div>

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between mb-4">

        <h2>Daftar Laundry</h2>

        <a href="/laundry/create"
           class="btn btn-custom">

           + Tambah Data

        </a>

    </div>

    <table class="table table-hover align-middle">

        <thead>
            <tr>
                <th>Nama</th>
                <th>Layanan</th>
                <th>Berat</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($laundries as $laundry)

            <tr>

                <td>{{ $laundry->nama_pelanggan }}</td>

                <td>{{ $laundry->jenis_layanan }}</td>

                <td>{{ $laundry->berat }} Kg</td>

                <td>Rp {{ number_format($laundry->harga) }}</td>

                <td>
                    {{ $laundry->sudah_diambil ? 'Sudah Diambil' : 'Belum Diambil' }}
                </td>

                <td>{{ $laundry->tanggal_masuk }}</td>

                <td>

                    <a href="/laundry/{{ $laundry->id }}/edit"
                       class="btn btn-edit">
                       Edit
                    </a>

                    <form action="/laundry/{{ $laundry->id }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-delete">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection