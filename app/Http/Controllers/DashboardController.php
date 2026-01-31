<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(DashboardRequest $request)
    {
        $from = $request->from;
        $to   = $request->to;

        // ===============================
        // QUERY DASAR
        // ===============================
        $query = Penjualan::query();

        if ($from && $to) {
            $query->whereBetween('tanggal', [$from, $to]);
        }

        // ===============================
        // REKAP HARIAN
        // ===============================
        $penjualan = $query->select(
            DB::raw('DATE(tanggal) as tanggal'),
            DB::raw('SUM(total_harga) as total'),
            DB::raw('COUNT(id) as transaksi')
        )
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->map(function ($item) {
                // total barang terjual per hari
                $barangTerjual = PenjualanDetail::whereHas('penjualan', function ($q) use ($item) {
                    $q->whereDate('tanggal', $item->tanggal);
                })->sum('qty');

                return [
                    'tanggal'        => Carbon::parse($item->tanggal)->translatedFormat('d F Y'),
                    'total'          => (int) $item->total,
                    'transaksi'      => (int) $item->transaksi,
                    'barang_terjual' => (int) $barangTerjual,
                    'avg'            => $item->transaksi > 0
                        ? (int) ($item->total / $item->transaksi)
                        : 0,
                ];
            });

        // ===============================
        // KPI
        // ===============================
        $totalOmzet = $penjualan->sum('total');
        $totalTransaksi = $penjualan->sum('transaksi');
        $totalBarang = $penjualan->sum('barang_terjual');
        $rataRata = $totalTransaksi > 0
            ? $totalOmzet / $totalTransaksi
            : 0;

        return view('dashboard', [
            'labels'         => $penjualan->pluck('tanggal'),
            'data'           => $penjualan->pluck('total'),
            'penjualan'      => $penjualan,
            'totalOmzet'     => $totalOmzet,
            'totalTransaksi' => $totalTransaksi,
            'totalBarang'    => $totalBarang,
            'rataRata'       => $rataRata,
            'from'           => $from,
            'to'             => $to,
        ]);
    }
}
