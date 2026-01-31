<?php

namespace App\Http\Controllers;

use App\Models\{Pembelian, PembelianDetail, Barang, Supplier};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Requests\PembelianRequest;
use Barryvdh\DomPDF\Facade\Pdf;


class PembelianController extends Controller
{

    public function index()
    {
        $pembelians = Pembelian::with([
            'supplier',
            'details.barang'
        ])->latest()->get();

        return view('pembelian.index', compact('pembelians'));
    }



    public function create()
    {
        $tanggal = Carbon::now()->format('Ymd');

        $last = Pembelian::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $urutan = $last
            ? intval(substr($last->no_pembelian, -4)) + 1
            : 1;

        $noPembelian = 'PB-' . $tanggal . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

        return view('pembelian.create', [
            'suppliers'    => Supplier::all(),
            'barangs'      => Barang::all(),
            'noPembelian'  => $noPembelian, // ⬅️ kirim ke view
        ]);
    }


    public function store(PembelianRequest $request)
    {
        DB::transaction(function () use ($request) {

            // 🔹 Generate No Pembelian
            $tanggal = Carbon::now()->format('Ymd');

            $last = Pembelian::whereDate('created_at', today())
                ->orderBy('id', 'desc')
                ->first();

            $urutan = $last
                ? intval(substr($last->no_pembelian, -4)) + 1
                : 1;

            $noPembelian = 'PB-' . $tanggal . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

            // 🔹 Header Pembelian
            $pembelian = Pembelian::create([
                'no_pembelian' => $noPembelian,
                'supplier_id' => $request->supplier_id,
                'tanggal' => now(),
                'total_harga' => 0,
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['barang_id']);

                PembelianDetail::create([
                    'pembelian_id' => $pembelian->id,
                    'barang_id' => $barang->id,
                    'qty' => $item['qty'],
                    'harga' => $barang->harga_beli,
                ]);

                $barang->increment('stock', $item['qty']);

                $total += $item['qty'] * $barang->harga_beli;
            }

            $pembelian->update(['total_harga' => $total]);
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Pembelian berhasil disimpan');
    }

    public function exportPDF()
    {
        $pembelians = Pembelian::with('details.barang', 'supplier')->get();

        $pdf = Pdf::loadView('pembelian.pdf', compact('pembelians'));
        return $pdf->download('pembelian.pdf');
    }
}
