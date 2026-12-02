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
            padding: 7px 6px;
            font-size: 8.8pt;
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
        <div class="judul">Jurnal Umum</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <?php
    $total_debit  = 0;
    $total_kredit = 0;
    ?>

    <table class="laporan" cellspacing="0" cellpadding="4">
        <thead>
            <tr>
                <th class="aturtengah" style="width: 14%;">Tanggal</th>
                <th class="aturkiri" style="width: 42%;">Keterangan</th>
                <th class="aturtengah" style="width: 12%;">Ref</th>
                <th class="aturkanan" style="width: 16%;">Debit (Rp)</th>
                <th class="aturkanan" style="width: 16%;">Kredit (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dttransaksi as $key => $value): ?>
                <?php
                $debit  = (float) ($value->debit ?? 0);
                $kredit = (float) ($value->kredit ?? 0);
                $total_debit  += $debit;
                $total_kredit += $kredit;
                ?>
                <tr>
                    <td class="aturtengah" style="width: 14%;"><?= esc($value->tanggal) ?></td>
                    <td class="aturkiri" style="width: 42%;">
                        <?php if ($debit != 0): ?>
                            <?= esc($value->nama_akun3) ?>
                        <?php else: ?>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<em><?= esc($value->nama_akun3) ?></em>
                        <?php endif; ?>
                    </td>
                    <td class="aturtengah" style="width: 12%;"><?= esc($value->kode_akun3) ?></td>
                    <td class="aturkanan" style="width: 16%;"><?= $debit != 0 ? number_format($debit, 0, ',', '.') : '-' ?></td>
                    <td class="aturkanan" style="width: 16%;"><?= $kredit != 0 ? number_format($kredit, 0, ',', '.') : '-' ?></td>
                </tr>
            <?php endforeach; ?>

            <tr class="grandtotal">
                <td colspan="3" class="aturkiri" style="width: 68%;">JUMLAH</td>
                <td class="aturkanan" style="width: 16%;"><?= number_format($total_debit, 0, ',', '.') ?></td>
                <td class="aturkanan" style="width: 16%;"><?= number_format($total_kredit, 0, ',', '.') ?></td>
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