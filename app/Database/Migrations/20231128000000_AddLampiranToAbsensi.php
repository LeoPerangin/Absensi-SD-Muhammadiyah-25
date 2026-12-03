<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLampiranToAbsensi extends Migration
{
    public function up()
    {
        $fields = [
            'lampiran' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'foto_capture', // place after existing column
            ],
        ];
        $this->forge->addColumn('absensi', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('absensi', 'lampiran');
    }
}
