<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Petugas extends Authenticatable
{
    use HasFactory;
    protected $primaryKey = 'id_petugas';
    public $timestamps = true;
    protected $table= 'petugas';
    protected $fillable=[
        'nama_petugas',
        'username',
        'password',
        'telp',
        'level',
    ];

    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isPetugas()
    {
        return $this->level === 'petugas';
    }
    

}
