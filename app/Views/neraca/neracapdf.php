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

        tr.major-head td {
            background-color: #1e3a5f;
            color: #ffffff;
            font-weight: bold;
            font-size: 9.5pt;
            padding: 6px 8px;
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
            padding-left: 20px !important;
        }
    </style>
</head>

<body>
    <div class="kop">
        <div class="judul">Laporan Posisi Keuangan</div>
        <div class="instansi">AKN IPB</div>
        <div class="periode">
            Periode: <?= (!empty($tglawal) && !empty($tglakhir)) ? date('d F Y', strtotime($tglawal)) . ' s/d ' . date('d F Y', strtotime($tglakhir)) : 'Semua Periode' ?>
        </div>
        <div class="satuan">(Disajikan dalam Rupiah)</div>
    </div>

    <?php
    $total_aktiva_lancar     = $total_aktiva_lancar     ?? 0;
    $total_aktiva_tetap      = $total_aktiva_tetap      ?? 0;
    $total_kewajiban_pendek  = $total_kewajiban_pendek  ?? 0;
    $total_kewajiban_panjang = $total_kewajiban_panjang ?? 0;

    $modal_pemilik = $modal_awal ?? 0;
    $laba_rugi_v   = $laba_rugi  ?? 0;
    $prive_v       = $prive      ?? 0;
    $laba_ditahan  = $laba_rugi_v - $prive_v;
    $total_ekuitas = $modal_pemilik + $laba_ditahan;
    ?>

    <table class="laporan" cellspacing="0" cellpadding="4">
        <thead>
            <tr>
                <th class="text-left" style="width: 56%;">Keterangan Akun</th>
                <th class="text-right" style="width: 22%;">Rincian (Rp)</th>
                <th class="text-right" style="width: 22%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <!-- ASET -->
            <tr class="major-head">
                <td colspan="3" class="text-left" style="width: 100%;">ASET</td>
            </tr>

            <!-- ASET LANCAR -->
            <tr class="sub-head">
                <td colspan="3" class="text-left" style="width: 100%;">Aset Lancar</td>
            </tr>
            <?php foreach ($dttransaksi as $value): ?>
                <?php if ((int) $value->kode_akun2 === 11): ?>
                    <?php
                    $debit  = (float) $value->jumdebit  + (float) ($value->jumdebits ?? 0);
                    $kredit = (float) $value->jumkredit + (float) ($value->jumkredits ?? 0);
                    $saldo  = $debit - $kredit;
                    $total_aktiva_lancar += $saldo;
                    ?>
                    <tr>
                        <td class="text-left indent" style="width: 56%;"><?= esc($value->nama_akun3) ?></td>
                        <td class="text-right" style="width: 22%;">
                            <?= $saldo >= 0 ? number_format($saldo, 0, ',', '.') : '(' . number_format(abs($saldo), 0, ',', '.') . ')' ?>
                        </td>
                        <td style="width: 22%;"></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <tr class="subtotal">
                <td class="text-left" style="width: 56%;">Jumlah Aset Lancar</td>
                <td style="width: 22%;"></td>
                <td class="text-right" style="width: 22%;"><?= number_format($total_aktiva_lancar, 0, ',', '.') ?></td>
            </tr>

            <!-- ASET TIDAK LANCAR -->
            <tr class="sub-head">
                <td colspan="3" class="text-left" style="width: 100%;">Aset Tidak Lancar</td>
            </tr>
            <?php foreach ($dttransaksi as $value): ?>
                <?php if ((int) $value->kode_akun2 === 12): ?>
                    <?php
                    $debit  = (float) $value->jumdebit  + (float) ($value->jumdebits ?? 0);
                    $kredit = (float) $value->jumkredit + (float) ($value->jumkredits ?? 0);
                    $saldo  = $debit - $kredit;
                    $total_aktiva_tetap += $saldo;
                    ?>
                    <tr>
                        <td class="text-left indent" style="width: 56%;"><?= esc($value->nama_akun3) ?></td>
                        <td class="text-right" style="width: 22%;">
                            <?= $saldo >= 0 ? number_format($saldo, 0, ',', '.') : '(' . number_format(abs($saldo), 0, ',', '.') . ')' ?>
                        </td>
                        <td style="width: 22%;"></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <tr class="subtotal">
                <td class="text-left" style="width: 56%;">Jumlah Aset Tidak Lancar</td>
                <td style="width: 22%;"></td>
                <td class="text-right" style="width: 22%;"><?= number_format($total_aktiva_tetap, 0, ',', '.') ?></td>
            </tr>

            <tr class="grandtotal">
                <td colspan="2" class="text-left" style="width: 78%;">JUMLAH ASET</td>
                <td class="text-right" style="width: 22%;"><?= number_format($total_aktiva_lancar + $total_aktiva_tetap, 0, ',', '.') ?></td>
            </tr>

            <tr>
                <td colspan="3" style="border: none; height: 8px;"></td>
            </tr>

            <!-- LIABILITAS DAN EKUITAS -->
            <tr class="major-head">
                <td colspan="3" class="text-left" style="width: 100%;">LIABILITAS DAN EKUITAS</td>
            </tr>

            <!-- LIABILITAS JANGKA PENDEK -->
            <tr class="sub-head">
                <td colspan="3" class="text-left" style="width: 100%;">Liabilitas Jangka Pendek</td>
            </tr>
            <?php foreach ($dttransaksi as $value): ?>
                <?php if ((int) $value->kode_akun2 === 21): ?>
                    <?php
                    $debit  = (float) $value->jumdebit  + (float) ($value->jumdebits ?? 0);
                    $kredit = (float) $value->jumkredit + (float) ($value->jumkredits ?? 0);
                    $saldo  = $debit - $kredit;
                    $total_kewajiban_pendek += $saldo;
                    ?>
                    <tr>
                        <td class="text-left indent" style="width: 56%;"><?= esc($value->nama_akun3) ?></td>
                        <td class="text-right" style="width: 22%;"><?= number_format(abs($saldo), 0, ',', '.') ?></td>
                        <td style="width: 22%;"></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <tr class="subtotal">
                <td class="text-left" style="width: 56%;">Jumlah Liabilitas Jangka Pendek</td>
                <td style="width: 22%;"></td>
                <td class="text-right" style="width: 22%;"><?= number_format(abs($total_kewajiban_pendek), 0, ',', '.') ?></td>
            </tr>

            <!-- LIABILITAS JANGKA PANJANG -->
            <tr class="sub-head">
                <td colspan="3" class="text-left" style="width: 100%;">Liabilitas Jangka Panjang</td>
            </tr>
            <?php foreach ($dttransaksi as $value): ?>
                <?php if ((int) $value->kode_akun2 === 22): ?>
                    <?php
                    $debit  = (float) $value->jumdebit  + (float) ($value->jumdebits ?? 0);
                    $kredit = (float) $value->jumkredit + (float) ($value->jumkredits ?? 0);
                    $saldo  = $debit - $kredit;
                    $total_kewajiban_panjang += $saldo;
                    ?>
                    <tr>
                        <td class="text-left indent" style="width: 56%;"><?= esc($value->nama_akun3) ?></td>
                        <td class="text-right" style="width: 22%;"><?= number_format(abs($saldo), 0, ',', '.') ?></td>
                        <td style="width: 22%;"></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <tr class="subtotal">
                <td class="text-left" style="width: 56%;">Jumlah Liabilitas Jangka Panjang</td>
                <td style="width: 22%;"></td>
                <td class="text-right" style="width: 22%;"><?= number_format(abs($total_kewajiban_panjang), 0, ',', '.') ?></td>
            </tr>

            <!-- EKUITAS -->
            <tr class="sub-head">
                <td colspan="3" class="text-left" style="width: 100%;">Ekuitas</td>
            </tr>
            <tr>
                <td class="text-left indent" style="width: 56%;">Modal Pemilik</td>
                <td class="text-right" style="width: 22%;"><?= number_format($modal_pemilik, 0, ',', '.') ?></td>
                <td style="width: 22%;"></td>
            </tr>
            <tr>
                <td class="text-left indent" style="width: 56%;">Saldo Laba</td>
                <td class="text-right" style="width: 22%;">
                    <?= $laba_ditahan >= 0 ? number_format($laba_ditahan, 0, ',', '.') : '(' . number_format(abs($laba_ditahan), 0, ',', '.') . ')' ?>
                </td>
                <td style="width: 22%;"></td>
            </tr>
            <tr class="subtotal">
                <td class="text-left" style="width: 56%;">Jumlah Ekuitas</td>
                <td style="width: 22%;"></td>
                <td class="text-right" style="width: 22%;"><?= number_format($total_ekuitas, 0, ',', '.') ?></td>
            </tr>

            <tr class="grandtotal">
                <td colspan="2" class="text-left" style="width: 78%;">JUMLAH LIABILITAS DAN EKUITAS</td>
                <td class="text-right" style="width: 22%;"><?= number_format(abs($total_kewajiban_pendek) + abs($total_kewajiban_panjang) + $total_ekuitas, 0, ',', '.') ?></td>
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
</body>

</html>