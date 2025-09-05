<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Masyarakat extends Authenticatable
{
    use HasFactory;
    protected $primaryKey = 'nik';  // Gunakan 'nik' sebagai primary key
    public $incrementing = false;   // Jika 'nik' bukan auto-incrementing
    protected $keyType = 'string';  // Jika 'nik' berupa string, bukan integer
    public $timestamps = true;
    protected $table= 'masyarakat';
    protected $fillable=[
        'nik',
        'nama',
        'username',
        'password',
        'telp',
    ];
    public function pengaduan()
{
    return $this->hasMany(Pengaduan::class, 'nik', 'nik');
}

}
