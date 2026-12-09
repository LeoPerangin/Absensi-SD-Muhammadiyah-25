<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $pass = password_hash('guru123', PASSWORD_BCRYPT);

        $data = [
            // 1. Operator Sekolah
            [
                'id'           => 1,
                'username'     => 'operator',
                'password'     => password_hash('operator123', PASSWORD_BCRYPT),
                'role'         => 'operator',
                'status_aktif' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            // 2. Kepala Sekolah
            [
                'id'           => 2,
                'username'     => 'kepsek',
                'password'     => password_hash('kepsek123', PASSWORD_BCRYPT),
                'role'         => 'kepsek',
                'status_aktif' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            // 3-5. Guru contoh awal
            ['id' => 3, 'username' => 'guru.ahmad', 'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'username' => 'guru.siti',  'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'username' => 'guru.budi',  'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            // 6-17. Guru sesuai Jadwal Piket SD Muhammadiyah 25 Medan 2026/2027
            ['id' => 6,  'username' => 'guru.putri',      'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7,  'username' => 'guru.sutan',      'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8,  'username' => 'guru.maryam',     'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9,  'username' => 'guru.jermina',    'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'username' => 'guru.rana',       'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'username' => 'guru.qadri',      'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'username' => 'guru.maisarah',   'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'username' => 'guru.firman',     'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'username' => 'guru.mawarni',    'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'username' => 'guru.anggi',      'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'username' => 'guru.atun',       'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 17, 'username' => 'guru.rusmaliyah', 'password' => $pass, 'role' => 'guru', 'status_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('pengguna')->insertBatch($data);
    }
}
