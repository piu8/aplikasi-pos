<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenjualanRequest;
use App\Models\{Penjualan, PenjualanDetail, Barang};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('details.barang')
            ->latest()
            ->get();

        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        // 🔹 Generate No Penjualan (SAMA DENGAN PEMBELIAN)
        $tanggal = Carbon::now()->format('Ymd');

        $last = Penjualan::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $urutan = $last
            ? intval(substr($last->no_penjualan, -4)) + 1
            : 1;

        $noPenjualan = 'PJ-' . $tanggal . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

        return view('penjualan.create', [
            'barangs'     => Barang::all(),
            'noPenjualan' => $noPenjualan, // ⬅️ dikirim ke view
        ]);
    }

    public function store(PenjualanRequest $request)
    {
        DB::transaction(function () use ($request) {

            // 🔹 Generate No Penjualan
            $tanggal = Carbon::now()->format('Ymd');

            $last = Penjualan::whereDate('created_at', today())
                ->orderBy('id', 'desc')
                ->first();

            $urutan = $last
                ? intval(substr($last->no_penjualan, -4)) + 1
                : 1;

            $noPenjualan = 'PJ-' . $tanggal . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

            // 🔹 Header penjualan
            $penjualan = Penjualan::create([
                'no_penjualan' => $noPenjualan,
                'tanggal'      => now(),
                'total_harga'  => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $barang = Barang::lockForUpdate()->findOrFail($item['barang_id']);

                // 🔴 Validasi stok
                if ($barang->stock < $item['qty']) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi");
                }

                PenjualanDetail::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id'    => $barang->id,
                    'qty'          => $item['qty'],
                    'harga'        => $barang->harga_jual,
                ]);

                $barang->decrement('stock', $item['qty']);

                $total += $item['qty'] * $barang->harga_jual;
            }

            $penjualan->update([
                'total_harga' => $total
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil disimpan');
    }

    public function exportPDF()
    {
        $penjualans = Penjualan::with('details.barang')->get();

        $pdf = Pdf::loadView('penjualan.pdf', compact('penjualans'));
        return $pdf->stream('penjualan.pdf'); // bisa juga download('penjualan.pdf')
    }
}
