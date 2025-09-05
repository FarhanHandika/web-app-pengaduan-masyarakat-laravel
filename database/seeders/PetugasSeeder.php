<?php

namespace Database\Seeders;

use App\Models\Petugas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $farhan_insert = [
            [
                'id_petugas' => '1',
                'nama_petugas' => 'Admin',
                'username' => 'Admin',
                'password' => Hash::make('1'),
                'telp' => '0891123123',
                'level' => 'admin'
            ],
            [
                'id_petugas' => '2',
                'nama_petugas' => 'Petugas',
                'username' => 'Petugas',
                'password' => Hash::make('1'),
                'telp' => '0891123123',
                'level' => 'petugas'
            ]
        ];
        foreach ($farhan_insert as $farhan) {
            Petugas::create([
                'id_petugas' => $farhan['id_petugas'],
                'nama_petugas' => $farhan['nama_petugas'],
                'username' => $farhan['username'],
                'password' => $farhan['password'],
                'telp' => $farhan['telp'],
                'level' => $farhan['level'],
            ]);
        }
    }
}
