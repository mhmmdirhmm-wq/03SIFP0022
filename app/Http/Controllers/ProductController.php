<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index()
    {
        return view('product.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {

            $data = Product::select([
                'id',
                'name',
                'descriptions',
                'price',
                'created_at'
            ]);

            return DataTables::of($data)
                ->addIndexColumn()

                ->editColumn('price', function ($row) {
                    return 'Rp ' . number_format($row->price, 0, ',', '.');
                })

                ->editColumn('created_at', function ($row) {
                    return $row->created_at
                        ? $row->created_at->format('d-m-Y')
                        : '-';
                })

                ->addColumn('action', function ($row) {

                    $btn = '
                    <a href="' . route('product.show', $row->id) . '" class="btn btn-success btn-sm">
                        Lihat
                    </a>

                    <a href="' . route('product.edit', $row->id) . '" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="' . route('product.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '

                        <button class="btn btn-danger btn-sm"
                        onclick="return confirm(\'Yakin ingin menghapus data?\')">
                            Hapus
                        </button>
                    </form>';

                    return $btn;
                })

                ->rawColumns(['action'])

                ->make(true);
        }
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'descriptions' => 'required',
            'price' => 'required|numeric'
        ]);

        Product::create([
            'name' => $request->name,
            'descriptions' => $request->descriptions,
            'price' => $request->price,
        ]);

        return redirect()->route('product')
            ->with('success', 'Product berhasil ditambahkan');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('product.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('product.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'descriptions' => 'required',
            'price' => 'required|numeric'
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name' => $request->name,
            'descriptions' => $request->descriptions,
            'price' => $request->price,
        ]);

        return redirect()->route('product')
            ->with('success', 'Product berhasil diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('product')
            ->with('success', 'Product berhasil dihapus');
    }

    public function cetakPdf()
    {
        $product = Product::all();

        $pdf = Pdf::loadView('product.cetak', [
            'product' => $product
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-product.pdf');
    }
}