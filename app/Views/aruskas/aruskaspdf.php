<style type="text/css">
    body {
        font-family: Helvetica, Arial, sans-serif;
        font-size: 9pt;
        color: #1f2937;
    }

    .kop {
        text-align: center;
        border-bottom: 2px solid #1e3a5f;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .judul {
        font-size: 14pt;
        font-weight: bold;
        color: #1e3a5f;
        margin: 0;
    }

    .instansi {
        font-size: 11pt;
        font-weight: bold;
        color: #374151;
        margin-top: 3px;
    }

    .periode {
        font-size: 9pt;
        color: #4b5563;
        margin-top: 3px;
    }

    .satuan {
        font-size: 8pt;
        font-style: italic;
        color: #6b7280;
        margin-top: 2px;
    }

    table.laporan {
        width: 100%;
        border-collapse: collapse;
    }

    table.laporan th {
        background-color: #1e3a5f;
        color: #ffffff;
        font-weight: bold;
        padding: 6px 8px;
        font-size: 9pt;
    }

    table.laporan td {
        padding: 5px 8px;
        font-size: 8.8pt;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    tr.sub-head td {
        background-color: #f1f5f9;
        color: #1e3a5f;
        font-weight: bold;
        border-top: 1px solid #cbd5e1;
        border-bottom: 1px solid #cbd5e1;
    }

    tr.subtotal td {
        font-weight: bold;
        background-color: #f8fafc;
        border-top: 1px solid #94a3b8;
        border-bottom: 1px solid #94a3b8;
    }

    tr.summary-row td {
        font-weight: bold;
        background-color: #f8fafc;
    }

    tr.grandtotal td {
        font-weight: bold;
        font-size: 9.5pt;
        color: #1e3a5f;
        background-color: #e8eef5;
        border-top: 1.5px solid #1e3a5f;
        border-bottom: 2.5px solid #1e3a5f;
        padding: 7px 8px;
    }

    .text-left {
        text-align: left;
    }

    .text-right {
        text-align: right;
    }

    .text-center {
        text-align: center;
    }

    .indent {
        padding-left: 18px !important;
    }

    .indent-sub {
        padding-left: 30px !important;
    }
</style>

<?php
function fmt_kas_pdf($angka)
{
    if ($angka < 0) {
        return '(' . number_format(abs($angka), 0, ',', '.') . ')';
    }
    return number_format($angka, 0, ',', '.');
}

$totpenerimaan  = 0;
$totpengeluaran = 0;
$tinvestasi     = 0;
$modal          = 0;
$tprive         = 0;
$saldo_awal     = $saldo_awal ?? 0;

foreach ($dttransaksi as $value) {
    if ($value->id_status == 1 && (float) $value->debit > 0) {
        $totpenerimaan += (float) $value->debit;
    }
}
?>

<div class="kop">
    <div class="judul">Laporan Arus Kas</div>
    <div class="instansi">AKN IPB</div>
    <div class="periode">
        Periode: <?= ($tglawal && $tglakhir) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
    </div>
    <div class="satuan">(Disajikan dalam Rupiah &mdash; Metode Langsung)</div>
</div>

<table class="laporan" cellspacing="0" cellpadding="4">
    <thead>
        <tr>
            <th class="text-left" style="width: 56%;">Keterangan Aktivitas</th>
            <th class="text-right" style="width: 22%;">Rincian (Rp)</th>
            <th class="text-right" style="width: 22%;">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <!-- AKTIVITAS OPERASI -->
        <tr class="sub-head">
            <td colspan="3" class="text-left" style="width: 100%;">ARUS KAS DARI AKTIVITAS OPERASI</td>
        </tr>
        <tr>
            <td class="text-left indent" style="width: 56%; font-weight: bold;">Penerimaan Kas dari Pelanggan</td>
            <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($totpenerimaan) ?></td>
            <td style="width: 22%;"></td>
        </tr>
        <tr>
            <td colspan="3" class="text-left indent" style="width: 100%; font-weight: bold; color: #374151;">Pengeluaran Kas:</td>
        </tr>
        <?php foreach ($dttransaksi as $value): ?>
            <?php if ($value->id_status == 2 && (float) $value->kredit > 0): ?>
                <?php
                $pengeluaran = (float) $value->kredit;
                $totpengeluaran += $pengeluaran;
                ?>
                <tr>
                    <td class="text-left indent-sub" style="width: 56%;"><?= esc($value->ket_jurnal ?? $value->ketjurnal ?? '-') ?></td>
                    <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf(-$pengeluaran) ?></td>
                    <td style="width: 22%;"></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
        <tr>
            <td class="text-left indent" style="width: 56%; font-weight: bold;">Total Pengeluaran Kas</td>
            <td style="width: 22%;"></td>
            <td class="text-right" style="width: 22%; font-weight: bold;"><?= fmt_kas_pdf(-$totpengeluaran) ?></td>
        </tr>
        <tr class="subtotal">
            <td colspan="2" class="text-left" style="width: 78%;">Kas Bersih Diperoleh dari (Digunakan untuk) Aktivitas Operasi</td>
            <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($totpenerimaan - $totpengeluaran) ?></td>
        </tr>

        <!-- AKTIVITAS INVESTASI -->
        <tr class="sub-head">
            <td colspan="3" class="text-left" style="width: 100%;">ARUS KAS DARI AKTIVITAS INVESTASI</td>
        </tr>
        <tr class="subtotal">
            <td colspan="2" class="text-left" style="width: 78%;">Kas Bersih Diperoleh dari (Digunakan untuk) Aktivitas Investasi</td>
            <td class="text-right" style="width: 22%;">-</td>
        </tr>

        <!-- AKTIVITAS PENDANAAN -->
        <tr class="sub-head">
            <td colspan="3" class="text-left" style="width: 100%;">ARUS KAS DARI AKTIVITAS PENDANAAN</td>
        </tr>
        <?php foreach ($dttransaksi as $value): ?>
            <?php if ($value->id_status == 3 && (float) $value->debit > 0 && (int) $value->debit == 30000000): ?>
                <?php
                $setor = (float) $value->debit;
                $modal += $setor;
                ?>
                <tr>
                    <td class="text-left indent" style="width: 56%;"><?= esc($value->ket_jurnal ?? $value->ketjurnal ?? 'Setoran Modal Tunai') ?></td>
                    <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($setor) ?></td>
                    <td style="width: 22%;"></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php foreach ($dttransaksi as $value): ?>
            <?php if ($value->id_status == 4 && (float) $value->kredit > 0): ?>
                <?php
                $prive = (float) $value->kredit;
                $tprive += $prive;
                ?>
                <tr>
                    <td class="text-left indent" style="width: 56%;"><?= esc($value->ket_jurnal ?? $value->ketjurnal ?? 'Pengambilan Pemilik (Prive)') ?></td>
                    <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf(-$prive) ?></td>
                    <td style="width: 22%;"></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php $tpendanaan = $modal - $tprive; ?>
        <tr class="subtotal">
            <td colspan="2" class="text-left" style="width: 78%;">Kas Bersih Diperoleh dari (Digunakan untuk) Aktivitas Pendanaan</td>
            <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($tpendanaan) ?></td>
        </tr>

        <!-- REKONSILIASI KAS & SETARA KAS -->
        <?php
        $kas_bersih_periode = ($totpenerimaan - $totpengeluaran) + $tinvestasi + $tpendanaan;
        $saldo_akhir = $saldo_awal + $kas_bersih_periode;
        ?>
        <tr class="summary-row">
            <td colspan="2" class="text-left" style="width: 78%;">Kenaikan / (Penurunan) Bersih Kas dan Setara Kas</td>
            <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($kas_bersih_periode) ?></td>
        </tr>
        <tr class="summary-row">
            <td colspan="2" class="text-left" style="width: 78%;">Kas dan Setara Kas Awal Periode</td>
            <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($saldo_awal) ?></td>
        </tr>
        <tr class="grandtotal">
            <td colspan="2" class="text-left" style="width: 78%;">KAS DAN SETARA KAS AKHIR PERIODE</td>
            <td class="text-right" style="width: 22%;"><?= fmt_kas_pdf($saldo_akhir) ?></td>
        </tr>
    </tbody>
</table>

<br><br>

<table border="0" style="width: 100%; border: none;">
    <tr>
        <td style="border: none; width: 60%; font-size: 8pt; color: #6b7280; vertical-align: bottom;">
            Dicetak pada: <?= date('d/m/Y') ?>
        </td>
        <td style="border: none; width: 40%; text-align: center; font-size: 9pt;">
            Mengetahui,<br><br><br><br>
            _________________________<br>
            <i>Bagian Akuntansi</i>
        </td>
    </tr>
</table>