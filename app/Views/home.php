<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
Dashboard &mdash; Sistem Informasi Akuntansi
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
function fmt_rp_home($val)
{
    $neg = $val < 0;
    $formatted = 'Rp ' . number_format(abs((float) $val), 0, ',', '.');
    return $neg ? '(' . $formatted . ')' : $formatted;
}

$totalKewajibanEkuitas = ($totalLiabilitas ?? 0) + ($totalEkuitas ?? 0);
$selisihNeraca = abs(($totalAset ?? 0) - $totalKewajibanEkuitas);
?>

<section class="section">
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="section-body">
        <div class="card mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">Selamat datang di Sistem Informasi Akuntansi</h2>
                    <h5 class="text-muted mb-0">Sekolah Vokasi IPB</h5>
                </div>
                <div class="mt-2 mt-md-0">
                    <a href="<?= site_url('aruskas') ?>" class="btn btn-primary btn-sm">Laporan Arus Kas</a>
                    <a href="<?= site_url('labarugi') ?>" class="btn btn-outline-primary btn-sm">Laporan Laba Rugi</a>
                </div>
            </div>
        </div>

        <!-- 4 Kartu Ringkasan -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card" style="border-left: 4px solid #3b82f6;">
                    <div class="card-body py-3">
                        <div class="text-muted small font-weight-bold">SALDO KAS (1101)</div>
                        <div class="h5 font-weight-bold mt-1 mb-0 text-dark"><?= fmt_rp_home($saldoKas ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card" style="border-left: 4px solid #10b981;">
                    <div class="card-body py-3">
                        <div class="text-muted small font-weight-bold">TOTAL PENDAPATAN</div>
                        <div class="h5 font-weight-bold mt-1 mb-0 text-success"><?= fmt_rp_home($totalPendapatan ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card" style="border-left: 4px solid #ef4444;">
                    <div class="card-body py-3">
                        <div class="text-muted small font-weight-bold">TOTAL BEBAN</div>
                        <div class="h5 font-weight-bold mt-1 mb-0 text-danger"><?= fmt_rp_home($totalBeban ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card" style="border-left: 4px solid #f59e0b;">
                    <div class="card-body py-3">
                        <div class="text-muted small font-weight-bold">LABA / (RUGI) BERSIH</div>
                        <div class="h5 font-weight-bold mt-1 mb-0 text-dark"><?= fmt_rp_home($labaBersih ?? 0) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Area + Ringkasan Neraca -->
        <div class="row mt-2">
            <div class="col-lg-7 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Pergerakan Saldo Akun Utama</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="grafikAkunHome" height="155"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Posisi Aset &amp; Pendanaan</h4>
                        <span class="badge <?= $selisihNeraca < 1 ? 'badge-success' : 'badge-warning' ?>">
                            <?= $selisihNeraca < 1 ? 'Seimbang' : 'Cek Selisih' ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Total Aset</span>
                                <strong><?= fmt_rp_home($totalAset ?? 0) ?></strong>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 100%;"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Liabilitas</span>
                                <strong><?= fmt_rp_home($totalLiabilitas ?? 0) ?></strong>
                            </div>
                            <?php $pctLiab = ($totalAset ?? 0) > 0 ? min(100, round((($totalLiabilitas ?? 0) / $totalAset) * 100)) : 0; ?>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-danger" style="width: <?= $pctLiab ?>%;"></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Ekuitas</span>
                                <strong><?= fmt_rp_home($totalEkuitas ?? 0) ?></strong>
                            </div>
                            <?php $pctEq = ($totalAset ?? 0) > 0 ? min(100, round((($totalEkuitas ?? 0) / $totalAset) * 100)) : 0; ?>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: <?= $pctEq ?>%;"></div>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <div class="small font-weight-bold text-muted mb-2">AKSES CEPAT LAPORAN</div>
                            <div class="d-flex flex-wrap" style="gap: 6px;">
                                <a href="<?= site_url('jurnalumum') ?>" class="btn btn-light btn-sm border">Jurnal Umum</a>
                                <a href="<?= site_url('neracasaldo') ?>" class="btn btn-light btn-sm border">Neraca Saldo</a>
                                <a href="<?= site_url('perubahanmodal') ?>" class="btn btn-light btn-sm border">Perubahan Modal</a>
                                <a href="<?= site_url('neraca') ?>" class="btn btn-light btn-sm border">Neraca</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxHome = document.getElementById('grafikAkunHome');
    if (ctxHome) {
        new Chart(ctxHome, {
            type: 'line',
            data: {
                labels: <?= json_encode($chartLabels ?? []) ?>,
                datasets: [{
                    label: 'Saldo Akun (Rp)',
                    data: <?= json_encode($chartValues ?? []) ?>,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.14)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#1d4ed8'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
<?= $this->endSection() ?>