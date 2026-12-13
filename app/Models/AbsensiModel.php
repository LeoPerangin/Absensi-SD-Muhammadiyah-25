<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'id_guru',
        'id_aturan',
        'tanggal',
        'waktu_masuk',
        'status',
        'lat_absen',
        'lng_absen',
        'jarak_meter',
        'skor_wajah',
        'foto_capture',
        'keterangan',
    ];

    /**
     * Ambil absensi guru pada tanggal tertentu.
     */
    public function getTodayByGuru(int $idGuru, ?string $tanggal = null): ?array
    {
        $tanggal ??= date('Y-m-d');

        return $this->where([
            'id_guru' => $idGuru,
            'tanggal' => $tanggal,
        ])->first();
    }

    /**
     * Riwayat absensi guru (terbaru dulu), opsional filter rentang tanggal.
     */
    public function getRiwayatByGuru(int $idGuru, int $limit = 40, ?string $dari = null, ?string $sampai = null): array
    {
        $builder = $this->where('id_guru', $idGuru);
        if ($dari !== null && $dari !== '') {
            $builder->where('tanggal >=', $dari);
        }
        if ($sampai !== null && $sampai !== '') {
            $builder->where('tanggal <=', $sampai);
        }

        return $builder->orderBy('tanggal', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Ringkasan status bulanan seorang guru.
     */
    public function getMonthlySummaryByGuru(int $idGuru, int $month, int $year): array
    {
        [$startDate, $endDate] = $this->monthDateRange($month, $year);

        $rows = $this->select('status, COUNT(*) as total')
            ->where('id_guru', $idGuru)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->groupBy('status')
            ->findAll();

        $summary = [
            'Hadir'     => 0,
            'Terlambat' => 0,
            'Izin'      => 0,
            'Sakit'     => 0,
            'Alpa'      => 0,
        ];

        foreach ($rows as $row) {
            $status = $row['status'];
            if (array_key_exists($status, $summary)) {
                $summary[$status] = (int) $row['total'];
            }
        }

        return $summary;
    }

    /**
     * Status seluruh guru untuk tanggal tertentu (untuk Beranda Operator & Koreksi).
     */
    public function getDailyTeacherStatuses(string $tanggal): array
    {
        return $this->db->table('guru g')
            ->select('g.id_guru, g.nama_lengkap, g.nip, g.jabatan, a.id as id_absensi, a.waktu_masuk, a.status, a.jarak_meter, a.skor_wajah, a.keterangan')
            ->join('absensi a', "a.id_guru = g.id_guru AND a.tanggal = " . $this->db->escape($tanggal), 'left')
            ->orderBy('g.nama_lengkap', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Rekap bulanan seluruh guru untuk halaman Rekap & Export, opsional filter nama/NIP.
     */
    public function getMonthlyRecapAll(int $month, int $year, string $search = ''): array
    {
        [$startDate, $endDate] = $this->monthDateRange($month, $year);
        return $this->getRecapByDateRange($startDate, $endDate, $search);
    }

    /**
     * Rekap seluruh guru berdasarkan rentang tanggal (mingguan, bulanan, tahunan), opsional filter nama/NIP.
     */
    public function getRecapByDateRange(string $startDate, string $endDate, string $search = ''): array
    {
        $guruBuilder = $this->db->table('guru')
            ->select('id_guru, nip, nama_lengkap, jabatan')
            ->orderBy('nama_lengkap', 'ASC');

        if ($search !== '') {
            $guruBuilder->groupStart()
                ->like('nama_lengkap', $search)
                ->orLike('nip', $search)
                ->groupEnd();
        }

        $gurus = $guruBuilder->get()->getResultArray();

        $rows = $this->select('id_guru, status, COUNT(*) as total')
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->groupBy('id_guru, status')
            ->findAll();

        $map = [];
        foreach ($rows as $r) {
            $map[$r['id_guru']][$r['status']] = (int) $r['total'];
        }

        $result = [];
        foreach ($gurus as $g) {
            $id        = $g['id_guru'];
            $hadir     = $map[$id]['Hadir'] ?? 0;
            $terlambat = $map[$id]['Terlambat'] ?? 0;
            $izin      = $map[$id]['Izin'] ?? 0;
            $sakit     = $map[$id]['Sakit'] ?? 0;
            $alpa      = $map[$id]['Alpa'] ?? 0;

            $result[] = [
                'id_guru'      => $id,
                'nip'          => $g['nip'],
                'nama_lengkap' => $g['nama_lengkap'],
                'jabatan'      => $g['jabatan'],
                'hadir'        => $hadir,
                'terlambat'    => $terlambat,
                'izin'         => $izin,
                'sakit'        => $sakit,
                'alpa'         => $alpa,
                'sakit_alpa'   => $sakit + $alpa,
            ];
        }

        return $result;
    }

    /**
     * Grafik kehadiran untuk periode harian (per status), mingguan (Sen-Sab), bulanan (W1-W4), atau tahunan (Jan-Des).
     */
    public function getAttendanceChartByPeriod(string $periode, string $startDate, string $endDate, int $totalGuru): array
    {
        if ($periode === 'harian') {
            $statuses = ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'];
            $counts   = array_fill_keys($statuses, 0);

            if ($totalGuru > 0) {
                $records = $this->select('status')
                    ->where('tanggal', $startDate)
                    ->findAll();

                foreach ($records as $rec) {
                    $st = $rec['status'] ?? '';
                    if (isset($counts[$st])) {
                        $counts[$st]++;
                    }
                }
            }

            $chart = [];
            foreach ($statuses as $st) {
                $pct     = $totalGuru > 0 ? (int) min(100, round(($counts[$st] / $totalGuru) * 100)) : 0;
                $chart[] = ['label' => $st, 'pct' => $pct];
            }

            return $chart;
        }

        if ($periode === 'mingguan') {
            $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            $buckets   = [];
            $startTs   = strtotime($startDate);
            for ($i = 0; $i < 6; $i++) {
                $tgl = date('Y-m-d', strtotime("+{$i} day", $startTs));
                $buckets[$tgl] = ['label' => $dayLabels[$i], 'present' => 0, 'pct' => 0];
            }

            if ($totalGuru > 0) {
                $records = $this->select('tanggal, status')
                    ->where('tanggal >=', $startDate)
                    ->where('tanggal <=', $endDate)
                    ->findAll();

                foreach ($records as $rec) {
                    $tgl = $rec['tanggal'];
                    if (isset($buckets[$tgl]) && in_array($rec['status'], ['Hadir', 'Terlambat'], true)) {
                        $buckets[$tgl]['present']++;
                    }
                }
                foreach ($buckets as &$b) {
                    $b['pct'] = (int) min(100, round(($b['present'] / $totalGuru) * 100));
                }
                unset($b);
            }

            return array_values(array_map(static fn ($b) => ['label' => $b['label'], 'pct' => $b['pct']], $buckets));
        }

        if ($periode === 'tahunan') {
            $monthLabels = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
            $buckets     = [];
            foreach ($monthLabels as $m => $lbl) {
                $buckets[$m] = ['label' => $lbl, 'present' => 0, 'days' => [], 'pct' => 0];
            }

            if ($totalGuru > 0) {
                $records = $this->select('tanggal, status')
                    ->where('tanggal >=', $startDate)
                    ->where('tanggal <=', $endDate)
                    ->findAll();

                foreach ($records as $rec) {
                    $m = (int) date('n', strtotime($rec['tanggal']));
                    if (isset($buckets[$m])) {
                        $buckets[$m]['days'][$rec['tanggal']] = true;
                        if (in_array($rec['status'], ['Hadir', 'Terlambat'], true)) {
                            $buckets[$m]['present']++;
                        }
                    }
                }
                foreach ($buckets as &$b) {
                    $dayCount = count($b['days']);
                    if ($dayCount > 0) {
                        $b['pct'] = (int) min(100, round(($b['present'] / ($totalGuru * $dayCount)) * 100));
                    }
                }
                unset($b);
            }

            return array_values(array_map(static fn ($b) => ['label' => $b['label'], 'pct' => $b['pct']], $buckets));
        }

        $month = (int) date('n', strtotime($startDate));
        $year  = (int) date('Y', strtotime($startDate));
        return $this->getWeeklyAttendanceChart($month, $year, $totalGuru);
    }

    /**
     * Hitung persentase kehadiran per minggu (W1-W4) dalam bulan tertentu.
     */
    public function getWeeklyAttendanceChart(int $month, int $year, int $totalGuru): array
    {
        $weeks = [
            ['label' => 'W1', 'start' => 1,  'end' => 7,  'pct' => 0],
            ['label' => 'W2', 'start' => 8,  'end' => 14, 'pct' => 0],
            ['label' => 'W3', 'start' => 15, 'end' => 21, 'pct' => 0],
            ['label' => 'W4', 'start' => 22, 'end' => 31, 'pct' => 0],
        ];

        if ($totalGuru <= 0) {
            return $weeks;
        }

        [$startDate, $endDate] = $this->monthDateRange($month, $year);

        $records = $this->select('tanggal, status')
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->findAll();

        foreach ($weeks as &$week) {
            $presentCount = 0;
            $activeDays = [];

            foreach ($records as $rec) {
                $d = (int) date('j', strtotime($rec['tanggal']));
                if ($d >= $week['start'] && $d <= $week['end']) {
                    $activeDays[$rec['tanggal']] = true;
                    if (in_array($rec['status'], ['Hadir', 'Terlambat'], true)) {
                        $presentCount++;
                    }
                }
            }

            $dayCount = count($activeDays);
            if ($dayCount > 0) {
                $week['pct'] = (int) min(100, round(($presentCount / ($totalGuru * $dayCount)) * 100));
            }
        }

        return $weeks;
    }

    private function monthDateRange(int $month, int $year): array
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end   = date('Y-m-t', strtotime($start));
        return [$start, $end];
    }
}
