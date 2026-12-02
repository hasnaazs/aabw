<!DOCTYPE html>
<html>

<head>
    <style type="text/css">
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            color: #1f2937;
        }

        .kop {
            text-align: center;
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .judul {
            font-weight: bold;
            font-size: 14pt;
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
            padding: 7px 8px;
            font-size: 9pt;
        }

        table.laporan td {
            padding: 6px 8px;
            font-size: 9pt;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        tr.section-title td {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #1e3a5f;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
        }

        tr.subtotal td {
            font-weight: bold;
            background-color: #f8fafc;
            border-top: 1px solid #94a3b8;
            border-bottom: 1px solid #94a3b8;
        }

        tr.grandtotal td {
            font-weight: bold;
            font-size: 10pt;
            color: #1e3a5f;
            background-color: #e8eef5;
            border-top: 1.5px solid #1e3a5f;
            border-bottom: 2.5px solid #1e3a5f;
            padding: 8px;
        }

        .aturkiri {
            text-align: left;
        }

        .aturkanan {
            text-align: right;
        }

        .aturtengah {
            text-align: center;
        }

        .indent {
            padding-left: 20px !important;
        }
    </style>
</head>

<body>
    <div class="kop">
        <div class="judul">Laporan Laba Rugi</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <?php
    $td = 0;
    $tk = 0;
    $tdjp = 0;
    $tkjp = 0;
    $totk = 0;
    $totd = 0;
    $lb_td = 0;
    $lb_tk = 0;
    $totns = 0;
    $totkd = 0;
    $pendapatan_items = [];
    $beban_items = [];

    foreach ($dttransaksi as $key => $value) {
        $d = $value->jumdebit;
        $k = $value->jumkredit;
        $neraca = $d - $k;

        $djp = $value->jumdebits;
        $kjp = $value->jumkredits;
        $neracajp = $djp - $kjp;

        if ($neracajp < 0) {
            $kreditnewjp = abs($neracajp);
            $tkjp = $tkjp + $kreditnewjp;
        } else {
            $kreditnewjp = 0;
        }

        if ($neracajp > 0) {
            $debitnewjp = $neracajp;
            $tdjp = $tdjp + $debitnewjp;
        } else {
            $debitnewjp = 0;
        }

        if ($neraca < 0) {
            $kreditnew = abs($neraca);
            $tk = $tk + $kreditnew;
        } else {
            $kreditnew = 0;
        }
        if ($neraca > 0) {
            $debitnew = $neraca;
            $td = $td + $debitnew;
        } else {
            $debitnew = 0;
        }

        $ns = $debitnew - $kreditnew + $value->jumdebits - $value->jumkredits;

        if ($ns > 0) {
            $debs = $ns;
            $totd = $totd + $debs;
        } else {
            $debs = 0;
        }

        if ($ns < 0) {
            $kres = abs($ns);
            $totk = $totk + $kres;
        } else {
            $kres = 0;
        }

        $kode_akun = $value->kode_akun3;
        $kode = substr($kode_akun, 0, 1);
        $kode_akun1 = $value->kode_akun1 ?? $kode;

        if ($kode == 4) {
            $lb_db = $kres;
            $lb_td = $lb_td + $lb_db;
        } else {
            $lb_db = 0;
        }
        if ($kode == 5) {
            $lb_kr = $debs;
            $lb_tk = $lb_tk + $lb_kr;
        } else {
            $lb_kr = 0;
        }

        if ($kode_akun1 == 4) {
            $pendapatan_items[] = [
                'nama'  => $value->nama_akun3,
                'nilai' => $lb_db,
            ];
        }
        if ($kode_akun1 == 5) {
            $beban_items[] = [
                'nama'  => $value->nama_akun3,
                'nilai' => $lb_kr,
            ];
        }
    }

    $laba_bersih = $lb_td - $lb_tk;
    ?>

    <table class="laporan" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th class="aturkiri" style="width: 56%;">Keterangan</th>
                <th class="aturkanan" style="width: 22%;">Rincian (Rp)</th>
                <th class="aturkanan" style="width: 22%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="section-title">
                <td colspan="3" class="aturkiri" style="width: 100%;">PENDAPATAN</td>
            </tr>
            <?php foreach ($pendapatan_items as $item): ?>
                <tr>
                    <td class="aturkiri indent" style="width: 56%;"><?= esc($item['nama']) ?></td>
                    <td class="aturkanan" style="width: 22%;"><?= number_format($item['nilai'], 0, ',', '.') ?></td>
                    <td style="width: 22%;"></td>
                </tr>
            <?php endforeach; ?>
            <tr class="subtotal">
                <td class="aturkiri" style="width: 56%;">Jumlah Pendapatan</td>
                <td style="width: 22%;"></td>
                <td class="aturkanan" style="width: 22%;"><?= number_format($lb_td, 0, ',', '.') ?></td>
            </tr>

            <tr class="section-title">
                <td colspan="3" class="aturkiri" style="width: 100%;">BEBAN USAHA</td>
            </tr>
            <?php foreach ($beban_items as $item): ?>
                <tr>
                    <td class="aturkiri indent" style="width: 56%;"><?= esc($item['nama']) ?></td>
                    <td class="aturkanan" style="width: 22%;"><?= number_format($item['nilai'], 0, ',', '.') ?></td>
                    <td style="width: 22%;"></td>
                </tr>
            <?php endforeach; ?>
            <tr class="subtotal">
                <td class="aturkiri" style="width: 56%;">Jumlah Beban Usaha</td>
                <td style="width: 22%;"></td>
                <td class="aturkanan" style="width: 22%;">(<?= number_format($lb_tk, 0, ',', '.') ?>)</td>
            </tr>

            <tr class="grandtotal">
                <td colspan="2" class="aturkiri" style="width: 78%;">
                    <?= $laba_bersih >= 0 ? 'LABA BERSIH PERIODE BERJALAN' : 'RUGI BERSIH PERIODE BERJALAN' ?>
                </td>
                <td class="aturkanan" style="width: 22%;">
                    <?= $laba_bersih >= 0 ? number_format($laba_bersih, 0, ',', '.') : '(' . number_format(abs($laba_bersih), 0, ',', '.') . ')' ?>
                </td>
            </tr>
        </tbody>
    </table>

    <br><br><br>

    <table border="0" style="width: 100%; border: none;">
        <tr>
            <td style="border: none; width: 60%; font-size: 8pt; color: #6b7280; vertical-align: bottom;">
                Dicetak pada: <?= date('d/m/Y') ?>
            </td>
            <td style="border: none; width: 40%; text-align: center; font-size: 9pt;">
                <?= date('l, d F Y') ?><br><br><br><br><br>
                <strong>Pimpinan AKN</strong>
            </td>
        </tr>
    </table>
</body>

</html>