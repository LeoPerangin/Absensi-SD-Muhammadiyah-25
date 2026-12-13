<?= $this->extend('layouts/mobile') ?>

<?= $this->section('content') ?>
<header class="sdm-header">
    <div class="sdm-header-row">
        <div>
            <div class="sdm-eyebrow"><?= session('role') === 'kepsek' ? 'Kepala Sekolah' : 'Operator' ?></div>
            <h1 class="sdm-header-title">Rekap dan laporan</h1>
        </div>
        <?php if (session('role') === 'kepsek'): ?>
            <a href="<?= base_url('logout') ?>" class="sdm-icon-btn" title="Keluar">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>
                </svg>
            </a>
        <?php endif; ?>
    </div>
</header>

<main class="sdm-content">
    <?php
    $qParam = ! empty($search) ? '&q=' . urlencode($search) : '';
    $aktif  = $periode ?? 'bulanan';
    ?>

    <!-- Pilihan Periode: Harian, Mingguan, Bulanan, Tahunan -->
    <div class="sdm-segment" style="margin-bottom: 12px; grid-template-columns: repeat(4, 1fr);">
        <a href="<?= base_url("operator/rekap?periode=harian&tanggal={$tanggalRef}{$qParam}") ?>" class="sdm-segment-btn <?= $aktif === 'harian' ? 'active' : '' ?>" style="padding:9px 4px; font-size:12px; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">Harian</a>
        <a href="<?= base_url("operator/rekap?periode=mingguan&tanggal={$tanggalRef}{$qParam}") ?>" class="sdm-segment-btn <?= $aktif === 'mingguan' ? 'active' : '' ?>" style="padding:9px 4px; font-size:12px; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">Mingguan</a>
        <a href="<?= base_url("operator/rekap?periode=bulanan&bulan={$month}&tahun={$year}{$qParam}") ?>" class="sdm-segment-btn <?= $aktif === 'bulanan' ? 'active' : '' ?>" style="padding:9px 4px; font-size:12px; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">Bulanan</a>
        <a href="<?= base_url("operator/rekap?periode=tahunan&tahun={$year}{$qParam}") ?>" class="sdm-segment-btn <?= $aktif === 'tahunan' ? 'active' : '' ?>" style="padding:9px 4px; font-size:12px; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">Tahunan</a>
    </div>

    <form action="<?= base_url('operator/rekap') ?>" method="get" class="sdm-card" style="display:flex; flex-wrap:wrap; gap:8px; align-items:center; padding:12px;">
        <input type="hidden" name="periode" value="<?= esc($aktif) ?>">
        <?php if ($aktif === 'harian'): ?>
            <input type="date" name="tanggal" class="sdm-input" value="<?= esc($tanggalRef) ?>" onchange="this.form.submit()" style="flex:0 0 138px;" aria-label="Tanggal rekap harian">
        <?php elseif ($aktif === 'mingguan'): ?>
            <input type="hidden" name="tanggal" value="<?= esc($tanggalRef) ?>">
        <?php elseif ($aktif === 'bulanan'): ?>
            <input type="hidden" name="bulan" value="<?= (int) $month ?>">
            <input type="hidden" name="tahun" value="<?= (int) $year ?>">
        <?php else: ?>
            <input type="hidden" name="tahun" value="<?= (int) $year ?>">
        <?php endif; ?>
        <input type="text" name="q" class="sdm-input" value="<?= esc($search ?? '') ?>" placeholder="Cari nama atau NIP guru..." style="flex:1; min-width:140px;">
        <button type="submit" class="sdm-btn-primary" style="width:auto; padding:0 14px; height:40px;">Cari</button>
    </form>

    <div class="sdm-card">
        <div class="sdm-card-header">
            <div style="display:flex; align-items:center; gap:8px;">
                <a href="<?= base_url("operator/rekap?{$prevQuery}{$qParam}") ?>" style="font-weight:700; color:var(--sdm-muted); padding:2px 6px;">&lsaquo;</a>
                <strong style="font-size:13px;"><?= esc($periodeLabel) ?></strong>
                <a href="<?= base_url("operator/rekap?{$nextQuery}{$qParam}") ?>" style="font-weight:700; color:var(--sdm-muted); padding:2px 6px;">&rsaquo;</a>
            </div>
            <span class="sdm-pill sdm-pill-green">Kehadiran <?= (int) $overallPct ?>%</span>
        </div>

        <div class="sdm-chart-bars" style="<?= $aktif === 'tahunan' ? 'gap:4px;' : '' ?>">
            <?php foreach ($chart as $w): ?>
                <?php $heightPct = max(8, (int) $w['pct']); ?>
                <div class="sdm-chart-col">
                    <div class="sdm-chart-pct" style="<?= $aktif === 'tahunan' ? 'font-size:9px;' : '' ?>"><?= (int) $w['pct'] ?>%</div>
                    <div class="sdm-chart-bar" style="height: <?= $heightPct ?>%;"></div>
                    <div class="sdm-chart-lbl" style="<?= $aktif === 'tahunan' ? 'font-size:9.5px;' : '' ?>"><?= esc($w['label']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="sdm-time-grid" style="margin-bottom: 14px;">
        <a href="<?= base_url("operator/rekap/export-pdf?{$exportQuery}{$qParam}") ?>" class="sdm-btn-soft-green">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>
            </svg>
            PDF
        </a>
        <a href="<?= base_url("operator/rekap/export-excel?{$exportQuery}{$qParam}") ?>" class="sdm-btn-soft-green">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/>
            </svg>
            Excel
        </a>
    </div>

    <div class="sdm-card">
        <table class="sdm-recap-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th class="num">H</th>
                    <th class="num">T</th>
                    <th class="num">I</th>
                    <th class="num">S/A</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rekap)): ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--sdm-muted);">Belum ada data guru.</td></tr>
                <?php else: ?>
                    <?php foreach ($rekap as $r): ?>
                        <?php $dailyInfo = $dailyWaktuMap[$r['id_guru']] ?? null; ?>
                        <tr>
                            <td>
                                <?= esc($r['nama_lengkap']) ?>
                                <?php if ($aktif === 'harian'): ?>
                                    <div style="font-size:11px; color:var(--sdm-muted); margin-top:2px;">
                                        <?php if (! empty($dailyInfo['waktu_masuk'])): ?>
                                            Masuk: <?= esc(substr($dailyInfo['waktu_masuk'], 0, 5)) ?> WIB
                                        <?php elseif (! empty($dailyInfo['status'])): ?>
                                            Status: <?= esc($dailyInfo['status']) ?>
                                        <?php else: ?>
                                            Belum absen
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="num" style="color:var(--sdm-green);"><?= (int) $r['hadir'] ?></td>
                            <td class="num" style="color:var(--sdm-amber-text);"><?= (int) $r['terlambat'] ?></td>
                            <td class="num" style="color:var(--sdm-blue-text);"><?= (int) $r['izin'] ?></td>
                            <td class="num" style="color:var(--sdm-red-text);"><?= (int) $r['sakit_alpa'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?= view('partials/nav_operator', ['activeNav' => $activeNav]) ?>
<?= $this->endSection() ?>
