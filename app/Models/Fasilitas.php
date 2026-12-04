<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'tbl_fasilitas';
    protected $primaryKey = 'id_fasilitas';
    protected $fillable = ['foto', 'judul', 'deskripsi'];
}
 
// app/Models/Profil.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
 
class Profil extends Model
{
    protected $table = 'tbl_profil';
    protected $primaryKey = 'id_profil';
    protected $fillable = ['foto', 'nama', 'kelas_jurusan', 'info_singkat', 'email'];
}


