<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategoris.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = Kategori::query();

        if (!empty($kode)) {
            $data_search = $data_search->where('kode', $kode);
        }
        if (!empty($nama)) {
            $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $data_search = $data_search->orderBy('id')->get();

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
            $item = Kategori::find($id);
        }

        return view('kategoris.form.index', [
            'item' => $item,
            'method' => $method
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'kode' => 'required|string|unique:kategoris,kode' . ($method == 'edit' ? ',' . $id : ''),
            'nama' => 'required|string|max:255',
        ]);

        if ($method == 'new') {
            $data_item = new Kategori;
            $data_item->kode = $request->kode;
            $data_item->nama = $request->nama;
        } else {
            $data_item = Kategori::find($id);
            $data_item->kode = $request->kode;
            $data_item->nama = $request->nama;
        }

        $data_item->save();

        return redirect('kategoris');
    }

    public function singleView($id)
    {
        $data = Kategori::with('masterItems')->find($id);

        return view('kategoris.single.index', [
            'data' => $data
        ]);
    }

    public function delete($id)
    {
        $kategori = Kategori::find($id);
        $kategori->delete();

        return redirect('kategoris');
    }

    public function printPdf($id)
    {
        $kategori = Kategori::with('masterItems')->findOrFail($id);

        $data = [
            'kategori'      => $kategori,
            'tanggal_cetak' => now()->format('d/m/Y H:i:s'),
        ];

        $pdf = Pdf::loadView('kategoris.pdf.detail', $data);
        $pdf->setPaper('a4', 'portrait');

        // Opsional: Aktifkan parser HTML5 untuk kompatibilitas CSS lebih baik
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        $filename = 'detail-kategori-' . $kategori->kode . '.pdf';

        return $pdf->download($filename);
    }
}
