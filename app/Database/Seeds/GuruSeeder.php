<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $data = [
            ['id_guru' => 1,  'id_pengguna' => 3,  'nip' => '198501012010011001', 'nama_lengkap' => 'Ahmad Fauzi, S.Pd.',                'jabatan' => 'Guru Kelas 1', 'no_hp' => '081234567801', 'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 2,  'id_pengguna' => 4,  'nip' => '199002152012042002', 'nama_lengkap' => 'Siti Nurhaliza, S.Pd.I.',           'jabatan' => 'Guru Kelas 2', 'no_hp' => '081234567802', 'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 3,  'id_pengguna' => 5,  'nip' => '198807202015031003', 'nama_lengkap' => 'Budi Santoso, S.Pd.',               'jabatan' => 'Guru Kelas 3', 'no_hp' => '081234567803', 'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 4,  'id_pengguna' => 6,  'nip' => null,                 'nama_lengkap' => 'Putri Alawiyah Aswari Lbs, S.Pd',   'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 5,  'id_pengguna' => 7,  'nip' => null,                 'nama_lengkap' => 'Sutan Parlindungan, S.Pd',          'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 6,  'id_pengguna' => 8,  'nip' => null,                 'nama_lengkap' => 'Siti Maryam Ritongga, S.Pd',        'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 7,  'id_pengguna' => 9,  'nip' => null,                 'nama_lengkap' => 'Jermina Siregar, SE',               'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 8,  'id_pengguna' => 10, 'nip' => null,                 'nama_lengkap' => 'Rana Salsabila Nst, S.Pd',          'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 9,  'id_pengguna' => 11, 'nip' => null,                 'nama_lengkap' => 'Qadri Maulida Marbun, S.Pd',        'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 10, 'id_pengguna' => 12, 'nip' => null,                 'nama_lengkap' => 'Maisarah, S.Pd.I',                  'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 11, 'id_pengguna' => 13, 'nip' => null,                 'nama_lengkap' => 'Firman Matondang, SH',              'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 12, 'id_pengguna' => 14, 'nip' => null,                 'nama_lengkap' => 'Mawarni, S.Pd',                     'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 13, 'id_pengguna' => 15, 'nip' => null,                 'nama_lengkap' => 'Anggi Al Ridha Lubis, S.Si',        'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 14, 'id_pengguna' => 16, 'nip' => null,                 'nama_lengkap' => 'Atun Rosdiati, S.Pd',               'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_guru' => 15, 'id_pengguna' => 17, 'nip' => null,                 'nama_lengkap' => 'Rusmaliyah, S.Pd.I',                'jabatan' => 'Guru',         'no_hp' => null,           'face_descriptor' => null, 'foto_wajah' => null, 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('guru')->insertBatch($data);
    }
}
