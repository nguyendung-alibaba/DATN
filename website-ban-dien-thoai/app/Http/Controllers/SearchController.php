<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        $results = SanPham::where('ten_san_pham', 'like', '%' . $query . '%')->get();

        return view('client.search', compact('query', 'results'));
    }

    public function autocomplete(Request $request)
    {
        $term = $request->get('term');

        $products = SanPham::where('ten_san_pham', 'LIKE', '%' . $term . '%')
            ->select('ten_san_pham', 'slug')
            ->limit(5)
            ->get();

        return response()->json($products);
    }
}
