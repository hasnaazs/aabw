<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;

class Home extends BaseController
{
    public function index()
    {
        if (! function_exists('logged_in') || ! logged_in()) {
            return view('welcome_message');
        }

        $transaksiModel = new ModelTransaksi();
        $db = \Config\Database::connect();

        // Hitung saldo kas (akun 1101)
        $kasRow = $db->table('tbl_nilai')
            ->select('COALESCE(SUM(debit), 0) AS total_debit, COALESCE(SUM(kredit), 0) AS total_kredit')
            ->where('kode_akun3', 1101)
            ->get()
            ->getRow();

        $saldoKas = (float) ($kasRow->total_debit ?? 0) - (float) ($kasRow->total_kredit ?? 0);

        // Hitung ringkasan pendapatan (kode_akun1 = 4) dan beban (kode_akun1 = 5) dari neraca lajur
        $rekapAkun = $transaksiModel->get_neracalajur();
        $totalPendapatan = 0;
        $totalBeban = 0;
        $totalAset = 0;
        $totalLiabilitas = 0;
        $totalEkuitas = 0;

        $chartLabels = [];
        $chartValues = [];

        foreach ($rekapAkun as $row) {
            $d = (float) ($row->jumdebit ?? 0) + (float) ($row->jumdebits ?? 0);
            $k = (float) ($row->jumkredit ?? 0) + (float) ($row->jumkredits ?? 0);
            $saldo = $d - $k;
            $kode1 = (int) substr((string) ($row->kode_akun3 ?? ''), 0, 1);

            if ($kode1 === 1) {
                $totalAset += $saldo;
            } elseif ($kode1 === 2) {
                $totalLiabilitas += abs($saldo);
            } elseif ($kode1 === 3) {
                $totalEkuitas += abs($saldo);
            } elseif ($kode1 === 4) {
                $totalPendapatan += abs($saldo);
            } elseif ($kode1 === 5) {
                $totalBeban += abs($saldo);
            }

            if (count($chartLabels) < 7 && abs($saldo) > 0) {
                $chartLabels[] = (string) ($row->nama_akun3 ?? $row->kode_akun3);
                $chartValues[] = round(abs($saldo));
            }
        }

        $labaBersih = $totalPendapatan - $totalBeban;

        $data = [
            'saldoKas'        => $saldoKas,
            'totalPendapatan' => $totalPendapatan,
            'totalBeban'      => $totalBeban,
            'labaBersih'      => $labaBersih,
            'totalAset'       => $totalAset,
            'totalLiabilitas' => $totalLiabilitas,
            'totalEkuitas'    => $totalEkuitas,
            'chartLabels'     => $chartLabels,
            'chartValues'     => $chartValues,
        ];

        return view('home', $data);
    }
}
