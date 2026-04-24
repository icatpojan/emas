<?php
// app/Models/Absensi.php
namespace App;

use Illuminate\Database\Eloquent\Model;

class Absensis extends Model
{
    protected $table = 'absensis';
    protected $fillable = ['nama', 'status'];
}
