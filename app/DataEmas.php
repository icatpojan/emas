<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DataEmas extends Model
{
  // Jika tabel Anda menggunakan nama lain, Anda bisa menambahkan ini:
  protected $table = 'dataemas';

  // Untuk mengamankan semua atribut, kita bisa mengosongkan guarded
  protected $guarded = [];
}
