<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laundry extends Model
{
    protected $fillable = [
    'nama_pelanggan',
    'jenis_layanan',
    'berat',
    'harga',
    'sudah_diambil',
    'tanggal_masuk'];
}
