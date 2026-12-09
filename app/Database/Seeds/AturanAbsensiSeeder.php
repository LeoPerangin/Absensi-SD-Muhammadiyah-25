<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AturanAbsensiSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Koordinat lokasi uji coba: Gg. Susuk 5, Jl. Abdul Hakim, Medan Selayang, Kota Medan
        $data = [
            'id_aturan'          => 1,
            'jam_masuk_piket'    => '06:45:00',
            'jam_masuk_normal'   => '07:00:00',
            'jam_pulang'         => '14:00:00',
            'toleransi_menit'    => 0,
            'latitude_sekolah'   => 3.55800000,   // Lat Gg. Susuk 5, Medan Selayang
            'longitude_sekolah'  => 98.64400000,  // Lng Gg. Susuk 5, Medan Selayang
            'radius_meter'       => 150,
            'created_at'         => $now,
            'updated_at'         => $now,
        ];

        $this->db->table('aturan_absensi')->insert($data);
    }
}
