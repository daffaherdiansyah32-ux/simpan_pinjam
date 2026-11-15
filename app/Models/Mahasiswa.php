<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $primarykey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nim', 'nama', 'jk', 'prodi', 'no_telp', 'alamat'];
}
