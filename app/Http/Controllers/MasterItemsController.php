<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $query = MasterItem::with('categories'); // Eager load relasi

        if (!empty($kode)) {
            $query->where('kode', $kode);
        }
        if (!empty($nama)) {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }
        if (!empty($hargamin) && !empty($hargamax)) {
            $query->where('harga_beli', '>=', $hargamin)
                ->where('harga_beli', '<=', $hargamax);
        }

        // Ambil data & format kategori jadi string comma-separated
        $data_search = $query
            ->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                $item->kategori = $item->categories->pluck('nama')->implode(', ');
                return $item;
            });

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::with('categories')->find($id);
        }

        $kategoris = Kategori::all();

        return view('master_items.form.index', [
            'item' => $item,
            'method' => $method,
            'kategoris' => $kategoris
        ]);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('categories')->where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old foto if exists
            if ($data_item->foto) {
                Storage::disk('public')->delete($data_item->foto);
            }
            $fotoPath = $request->file('foto')->store('master_items', 'public');
            $data_item->foto = $fotoPath;
        }

        $data_item->save();

        // Sync categories
        if ($request->has('categories')) {
            $data_item->categories()->sync($request->categories);
        } else {
            $data_item->categories()->detach();
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);
        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }
        $item->categories()->detach();
        $item->delete();
        return redirect('master-items');
    }

    public function export(Request $request)
    {
        // Ambil filter dari request
        $filters = [
            'kode' => $request->query('kode'),
            'nama' => $request->query('nama'),
            'hargamin' => $request->query('hargamin'),
            'hargamax' => $request->query('hargamax'),
        ];

        // Query data dengan filter
        $items = MasterItem::with('categories')
            ->when(!empty($filters['kode']), fn($q, $v) => $q->where('kode', $v))
            ->when(!empty($filters['nama']), fn($q, $v) => $q->where('nama', 'LIKE', '%' . $v . '%'))
            ->when(!empty($filters['hargamin']) && !empty($filters['hargamax']), function($q) use ($filters) {
                $q->where('harga_beli', '>=', $filters['hargamin'])
                  ->where('harga_beli', '<=', $filters['hargamax']);
            })
            ->orderBy('id')
            ->get();

        // Nama file
        $filename = 'master-items-' . date('Y-m-d-His') . '.csv';

        // Header CSV
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        // Callback untuk generate CSV
        $callback = function() use ($items) {
            $file = fopen('php://output', 'w');

            // ✅ BOM untuk encoding UTF-8 agar karakter Indonesia tidak rusak di Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom
            fputcsv($file, [
                'No',
                'Nama Kategori',
                'Nama Items',
                'Nama Supplier',
                'Harga',
                'Laba',
                'Harga Jual',
            ], ';'); // Gunakan separator ; agar kompatibel dengan Excel region Indonesia

            // Data rows
            foreach ($items as $index => $item) {
                // Format kategori: ambil nama, join dengan koma
                $kategori_nama = $item->categories->pluck('nama')->implode(', ') ?: '-';

                // Hitung harga jual
                $harga_jual = round($item->harga_beli + ($item->harga_beli * $item->laba / 100));

                fputcsv($file, [
                    $index + 1,                      // No (urutan)
                    $kategori_nama,                  // Nama Kategori
                    $item->nama,                     // Nama Items
                    $item->supplier ?? '-',          // Nama Supplier
                    $item->harga_beli,               // Harga Beli
                    $item->laba . '%',               // Laba (%)
                    $harga_jual,                     // Harga Jual
                ], ';');
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }
}
