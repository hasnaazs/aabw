<!DOCTYPE html>
<html>

<head>
    <style type="text/css">
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 8pt;
            color: #1f2937;
        }

        .kop {
            text-align: center;
            border-bottom: 1.5px solid #1e3a5f;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }

        .judul {
            font-weight: bold;
            font-size: 12.5pt;
            color: #1e3a5f;
            margin: 0;
            text-transform: uppercase;
        }

        .instansi {
            font-size: 9.5pt;
            font-weight: bold;
            color: #374151;
            margin-top: 1px;
        }

        .periode {
            font-size: 8pt;
            color: #4b5563;
            margin-top: 1px;
        }

        .satuan {
            font-size: 7.2pt;
            font-style: italic;
            color: #6b7280;
            margin-top: 1px;
        }

        table.laporan {
            width: 100%;
            border-collapse: collapse;
        }

        table.laporan th {
            background-color: #1e3a5f;
            color: #ffffff;
            font-weight: bold;
            padding: 3px 2px;
            font-size: 7.2pt;
            border: 0.5px solid #2c4c75;
        }

        table.laporan td {
            padding: 2.3px 2px;
            font-size: 7pt;
            border-bottom: 0.5px solid #d1d5db;
            border-right: 0.5px solid #e5e7eb;
            vertical-align: middle;
        }

        tr.grandtotal td {
            font-weight: bold;
            font-size: 7.2pt;
            color: #1e3a5f;
            background-color: #e8eef5;
            border-top: 1.5px solid #1e3a5f;
            border-bottom: 2px solid #1e3a5f;
            padding: 3.5px 2px;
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
    </style>
</head>

<body>
    <div class="kop">
        <div class="judul">Laporan Neraca Lajur</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <table class="laporan" cellspacing="0" cellpadding="2">
        <thead>
            <tr>
                <th class="aturtengah" rowspan="2" style="width: 6%; vertical-align: middle;">Kode</th>
                <th class="aturkiri" rowspan="2" style="width: 19%; vertical-align: middle;">Nama Akun</th>
                <th class="aturtengah" colspan="2" style="width: 15%;">Neraca Saldo</th>
                <th class="aturtengah" colspan="2" style="width: 15%;">Penyesuaian</th>
                <th class="aturtengah" colspan="2" style="width: 15%;">NS Disesuaikan</th>
                <th class="aturtengah" colspan="2" style="width: 15%;">Laba Rugi</th>
                <th class="aturtengah" colspan="2" style="width: 15%;">Neraca</th>
            </tr>
            <tr>
                <th class="aturkanan" style="width: 7.5%;">Debit</th>
                <th class="aturkanan" style="width: 7.5%;">Kredit</th>
                <th class="aturkanan" style="width: 7.5%;">Debit</th>
                <th class="aturkanan" style="width: 7.5%;">Kredit</th>
                <th class="aturkanan" style="width: 7.5%;">Debit</th>
                <th class="aturkanan" style="width: 7.5%;">Kredit</th>
                <th class="aturkanan" style="width: 7.5%;">Debit</th>
                <th class="aturkanan" style="width: 7.5%;">Kredit</th>
                <th class="aturkanan" style="width: 7.5%;">Debit</th>
                <th class="aturkanan" style="width: 7.5%;">Kredit</th>
            </tr>
        </thead>
        <tbody>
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
            ?>
            <?php foreach ($dttransaksi as $key => $value): ?>
                <?php
                $d = $value->jumdebit;
                $k = $value->jumkredit;
                $neraca = $d - $k;

                // Jurnal Penyesuaian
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

                // NS Disesuaikan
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

                // Laba Rugi
                $kode_akun = $value->kode_akun3;
                $kode = substr($kode_akun, 0, 1);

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

                // Neraca
                if ($kode <= 3 and $ns > 0) {
                    $nrbs = $debs;
                    $totns = $totns + $nrbs;
                } else {
                    $nrbs = 0;
                }

                if ($kode <= 3 and $ns < 0) {
                    $nrkd = abs($ns);
                    $totkd = $totkd + $nrkd;
                } else {
                    $nrkd = 0;
                }
                ?>
                <tr>
                    <td class="aturtengah" style="width: 6%;"><?= esc($value->kode_akun3) ?></td>
                    <td class="aturkiri" style="width: 19%;"><?= esc($value->nama_akun3) ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $debitnew != 0 ? number_format($debitnew, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $kreditnew != 0 ? number_format($kreditnew, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $debitnewjp != 0 ? number_format($debitnewjp, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $kreditnewjp != 0 ? number_format($kreditnewjp, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $debs != 0 ? number_format($debs, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $kres != 0 ? number_format($kres, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $lb_db != 0 ? number_format($lb_db, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $lb_kr != 0 ? number_format($lb_kr, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $nrbs != 0 ? number_format($nrbs, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 7.5%;"><?= $nrkd != 0 ? number_format($nrkd, 0, ',', '.') : '-' ?></td>
                </tr>
            <?php endforeach; ?>

            <tr class="grandtotal">
                <td colspan="2" class="aturtengah" style="width: 25%;">JUMLAH</td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($td, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($tk, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($tdjp, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($tkjp, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($totd, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($totk, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($lb_td, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($lb_tk, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($totns, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 7.5%;"><?= number_format($totkd, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <table nobr="true" border="0" style="width: 100%; border: none;">
        <tr>
            <td style="border: none; width: 70%; padding-top: 18px; font-size: 7.5pt; color: #6b7280; vertical-align: bottom;">
                Dicetak pada: <?= date('d/m/Y') ?>
            </td>
            <td style="border: none; width: 30%; padding-top: 18px; text-align: center; font-size: 8pt;">
                <?= date('l, d F Y') ?><br><br><br>
                <strong>Pimpinan AKN</strong>
            </td>
        </tr>
    </table>
</body>

</html>