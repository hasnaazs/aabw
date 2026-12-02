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
            padding: 5px 5px;
            font-size: 8.5pt;
            border: 0.5px solid #2c4c75;
        }

        table.laporan td {
            padding: 5px 5px;
            font-size: 8.5pt;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        tr.grandtotal td {
            font-weight: bold;
            font-size: 8.8pt;
            color: #1e3a5f;
            background-color: #e8eef5;
            border-top: 1.5px solid #1e3a5f;
            border-bottom: 2.5px solid #1e3a5f;
            padding: 6px 5px;
        }

        .aturangka {
            text-align: right;
        }

        .aturkiri {
            text-align: left;
        }

        .aturtengah {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="kop">
        <div class="judul">Posting Buku Besar</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <table class="laporan" cellspacing="0" cellpadding="4">
        <thead>
            <tr>
                <th class="aturtengah" rowspan="2" style="width: 11%; vertical-align: middle;">Tanggal</th>
                <th class="aturkiri" rowspan="2" style="width: 23%; vertical-align: middle;">Keterangan</th>
                <th class="aturtengah" rowspan="2" style="width: 8%; vertical-align: middle;">Ref</th>
                <th class="aturangka" rowspan="2" style="width: 14%; vertical-align: middle;">Debit (Rp)</th>
                <th class="aturangka" rowspan="2" style="width: 14%; vertical-align: middle;">Kredit (Rp)</th>
                <th class="aturtengah" colspan="2" style="width: 30%;">Saldo (Rp)</th>
            </tr>
            <tr>
                <th class="aturangka" style="width: 15%;">Debit</th>
                <th class="aturangka" style="width: 15%;">Kredit</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $dbt        = 0;
            $ndbt1      = 0;
            $ndbt2      = 0;
            $tot_debit  = 0;
            $tot_kredit = 0;
            ?>
            <?php foreach ($dttransaksi as $key => $value): ?>
                <?php
                $debit  = (float) ($value->debit ?? 0);
                $kredit = (float) ($value->kredit ?? 0);
                $tot_debit  += $debit;
                $tot_kredit += $kredit;

                if ($debit) {
                    $dbt = $dbt + $debit;
                } else {
                    $dbt = $dbt - $kredit;
                }

                $ndbt1 = $dbt >= 0 ? $dbt : 0;
                $ndbt2 = $dbt < 0 ? $dbt : 0;
                $ket   = $value->ket_jurnal ?? $value->ketjurnal ?? '';
                ?>
                <tr>
                    <td class="aturtengah" style="width: 11%;"><?= esc($value->tanggal) ?></td>
                    <td class="aturkiri" style="width: 23%;"><?= esc($ket) ?></td>
                    <td class="aturtengah" style="width: 8%;"><?= esc($value->kode_akun3) ?></td>
                    <td class="aturangka" style="width: 14%;"><?= $debit != 0 ? number_format($debit, 0, ',', '.') : '-' ?></td>
                    <td class="aturangka" style="width: 14%;"><?= $kredit != 0 ? number_format($kredit, 0, ',', '.') : '-' ?></td>
                    <td class="aturangka" style="width: 15%;"><?= number_format($ndbt1, 0, ',', '.') ?></td>
                    <td class="aturangka" style="width: 15%;"><?= number_format(abs($ndbt2), 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>

            <tr class="grandtotal">
                <td colspan="3" class="aturkiri" style="width: 42%;">TOTAL MUTASI &amp; SALDO AKHIR</td>
                <td class="aturangka" style="width: 14%;"><?= number_format($tot_debit, 0, ',', '.') ?></td>
                <td class="aturangka" style="width: 14%;"><?= number_format($tot_kredit, 0, ',', '.') ?></td>
                <td class="aturangka" style="width: 15%;"><?= number_format($ndbt1, 0, ',', '.') ?></td>
                <td class="aturangka" style="width: 15%;"><?= number_format(abs($ndbt2), 0, ',', '.') ?></td>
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