<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JadwalPiketSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $rows = [
            // Piket Pagi di Gerbang Depan (TP 2026/2027)
            [4,  'Senin',  'piket_pagi'],      // Putri Alawiyah Aswari Lbs, S.Pd
            [5,  'Senin',  'piket_pagi'],      // Sutan Parlindungan, S.Pd
            [6,  'Senin',  'piket_pagi'],      // Siti Maryam Ritongga, S.Pd
            [7,  'Senin',  'piket_pagi'],      // Jermina Siregar, SE
            [8,  'Selasa', 'piket_pagi'],      // Rana Salsabila Nst, S.Pd
            [9,  'Selasa', 'piket_pagi'],      // Qadri Maulida Marbun, S.Pd
            [10, 'Selasa', 'piket_pagi'],      // Maisarah, S.Pd.I
            [11, 'Selasa', 'piket_pagi'],      // Firman Matondang, SH
            [7,  'Rabu',   'piket_pagi'],      // Jermina Siregar, SE
            [12, 'Rabu',   'piket_pagi'],      // Mawarni, S.Pd
            [5,  'Rabu',   'piket_pagi'],      // Sutan Parlindungan, S.Pd
            [13, 'Rabu',   'piket_pagi'],      // Anggi Al Ridha Lubis, S.Si
            [14, 'Kamis',  'piket_pagi'],      // Atun Rosdiati, S.Pd
            [15, 'Kamis',  'piket_pagi'],      // Rusmaliyah, S.Pd.I
            [12, 'Kamis',  'piket_pagi'],      // Mawarni, S.Pd
            [10, 'Kamis',  'piket_pagi'],      // Maisarah, S.Pd.I
            [11, 'Jumat',  'piket_pagi'],      // Firman Matondang, SH
            [6,  'Jumat',  'piket_pagi'],      // Siti Maryam Ritongga, S.Pd
            [8,  'Jumat',  'piket_pagi'],      // Rana Salsabila Nst, S.Pd
            [9,  'Jumat',  'piket_pagi'],      // Qadri Maulida Marbun, S.Pd
            [14, 'Sabtu',  'piket_pagi'],      // Atun Rosdiati, S.Pd
            [4,  'Sabtu',  'piket_pagi'],      // Putri Alawiyah Aswari Lbs, S.Pd
            [13, 'Sabtu',  'piket_pagi'],      // Anggi Al Ridha Lubis, S.Si
            [15, 'Sabtu',  'piket_pagi'],      // Rusmaliyah, S.Pd.I

            // Piket Istirahat di Tangga (TP 2026/2027)
            [5,  'Senin',  'piket_istirahat'], // Sutan Parlindungan, S.Pd
            [12, 'Senin',  'piket_istirahat'], // Mawarni, S.Pd
            [10, 'Selasa', 'piket_istirahat'], // Maisarah, S.Pd.I
            [15, 'Selasa', 'piket_istirahat'], // Rusmaliyah, S.Pd.I
            [11, 'Rabu',   'piket_istirahat'], // Firman Matondang, SH
            [5,  'Rabu',   'piket_istirahat'], // Sutan Parlindungan, S.Pd
            [11, 'Kamis',  'piket_istirahat'], // Firman Matondang, SH
            [13, 'Kamis',  'piket_istirahat'], // Anggi Al Ridha Lubis, S.Si
            [15, 'Jumat',  'piket_istirahat'], // Rusmaliyah, S.Pd.I
            [7,  'Jumat',  'piket_istirahat'], // Jermina Siregar, SE
            [10, 'Sabtu',  'piket_istirahat'], // Maisarah, S.Pd.I
            [12, 'Sabtu',  'piket_istirahat'], // Mawarni, S.Pd
        ];

        $data = array_map(static fn ($r) => [
            'id_guru'     => $r[0],
            'hari'        => $r[1],
            'jenis_piket' => $r[2],
            'created_at'  => $now,
            'updated_at'  => $now,
        ], $rows);

        $this->db->table('jadwal_piket')->insertBatch($data);
    }
}
