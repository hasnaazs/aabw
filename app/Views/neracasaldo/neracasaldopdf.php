<!DOCTYPE html>
<html>

<head>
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
            margin-bottom: 16px;
        }

        .judul {
            font-weight: bold;
            font-size: 14pt;
            color: #1e3a5f;
            margin: 0;
            text-transform: uppercase;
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
            padding: 6px 6px;
            font-size: 8.8pt;
            border: 0.5px solid #2c4c75;
        }

        table.laporan td {
            padding: 5.5px 6px;
            font-size: 8.8pt;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        tr.grandtotal td {
            font-weight: bold;
            font-size: 9.2pt;
            color: #1e3a5f;
            background-color: #e8eef5;
            border-top: 1.5px solid #1e3a5f;
            border-bottom: 2.5px solid #1e3a5f;
            padding: 7px 6px;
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
        <div class="judul">Neraca Saldo</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <table class="laporan" cellspacing="0" cellpadding="4">
        <thead>
            <tr>
                <th class="aturtengah" rowspan="2" style="width: 16%; vertical-align: middle;">Kode Akun</th>
                <th class="aturkiri" rowspan="2" style="width: 44%; vertical-align: middle;">Nama Akun</th>
                <th class="aturtengah" colspan="2" style="width: 40%;">Saldo (Rp)</th>
            </tr>
            <tr>
                <th class="aturkanan" style="width: 20%;">Debit</th>
                <th class="aturkanan" style="width: 20%;">Kredit</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $td = 0;
            $tk = 0;
            ?>
            <?php foreach ($dttransaksi as $key => $value): ?>
                <?php
                $d = $value->jumdebit;
                $k = $value->jumkredit;
                $neraca = $d - $k;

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
                ?>
                <tr>
                    <td class="aturtengah" style="width: 16%;"><?= esc($value->kode_akun3) ?></td>
                    <td class="aturkiri" style="width: 44%;"><?= esc($value->nama_akun3) ?></td>
                    <td class="aturkanan" style="width: 20%;"><?= $debitnew != 0 ? number_format($debitnew, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 20%;"><?= $kreditnew != 0 ? number_format($kreditnew, 0, ',', '.') : '-' ?></td>
                </tr>
            <?php endforeach; ?>

            <tr class="grandtotal">
                <td colspan="2" class="aturkiri" style="width: 60%;">JUMLAH</td>
                <td class="aturkanan" style="width: 20%;"><?= number_format($td, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 20%;"><?= number_format($tk, 0, ',', '.') ?></td>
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