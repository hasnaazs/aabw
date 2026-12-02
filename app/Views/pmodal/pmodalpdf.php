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
            margin-bottom: 18px;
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
            padding: 7px 8px;
            font-size: 9pt;
        }

        table.laporan td {
            padding: 7px 8px;
            font-size: 9pt;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        tr.row-bold td {
            font-weight: bold;
            background-color: #f8fafc;
        }

        tr.subtotal td {
            font-weight: bold;
            background-color: #f1f5f9;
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
            padding-left: 22px !important;
        }
    </style>
</head>

<body>
    <div class="kop">
        <div class="judul">Laporan Perubahan Ekuitas</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <?php
    $modal_awal  = (float) ($dttransaksi['modal_awal'] ?? 0);
    $laba_rugi   = (float) ($dttransaksi['laba_rugi'] ?? 0);
    $prive_abs   = abs((float) ($dttransaksi['prive'] ?? 0));
    $penambahan  = (float) ($dttransaksi['penambahan_modal'] ?? 0);
    $modal_akhir = (float) ($dttransaksi['modal_akhir'] ?? 0);
    ?>

    <table class="laporan" cellspacing="0" cellpadding="6">
        <thead>
            <tr>
                <th class="text-left" style="width: 56%;">Komponen Ekuitas</th>
                <th class="text-right" style="width: 22%;">Rincian (Rp)</th>
                <th class="text-right" style="width: 22%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="row-bold">
                <td colspan="2" class="text-left" style="width: 78%;">Saldo Awal Ekuitas (Modal Awal)</td>
                <td class="text-right" style="width: 22%;"><?= number_format($modal_awal, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-left" style="width: 100%; font-weight: bold; color: #374151;">Perubahan Ekuitas:</td>
            </tr>
            <tr>
                <td class="text-left indent" style="width: 56%;">Laba (Rugi) Bersih Periode Berjalan</td>
                <td class="text-right" style="width: 22%;">
                    <?= $laba_rugi >= 0 ? number_format($laba_rugi, 0, ',', '.') : '(' . number_format(abs($laba_rugi), 0, ',', '.') . ')' ?>
                </td>
                <td style="width: 22%;"></td>
            </tr>
            <tr>
                <td class="text-left indent" style="width: 56%;">Pengambilan Pemilik (Prive)</td>
                <td class="text-right" style="width: 22%;">
                    <?= $prive_abs > 0 ? '(' . number_format($prive_abs, 0, ',', '.') . ')' : '0' ?>
                </td>
                <td style="width: 22%;"></td>
            </tr>
            <tr class="subtotal">
                <td colspan="2" class="text-left" style="width: 78%;">Kenaikan / (Penurunan) Ekuitas</td>
                <td class="text-right" style="width: 22%;">
                    <?= $penambahan >= 0 ? number_format($penambahan, 0, ',', '.') : '(' . number_format(abs($penambahan), 0, ',', '.') . ')' ?>
                </td>
            </tr>
            <tr class="grandtotal">
                <td colspan="2" class="text-left" style="width: 78%;">SALDO AKHIR EKUITAS (MODAL AKHIR)</td>
                <td class="text-right" style="width: 22%;"><?= number_format($modal_akhir, 0, ',', '.') ?></td>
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
                Mengetahui,<br><br><br><br>
                _________________________<br>
                <i>Bagian Akuntansi</i>
            </td>
        </tr>
    </table>
</body>

</html>