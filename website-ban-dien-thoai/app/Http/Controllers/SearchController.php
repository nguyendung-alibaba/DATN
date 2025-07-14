<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    //

    public function index(Request $request)
    {
        $query = $request->input('query');
        $results = SanPham::where('name', 'like', "%$query%")->get();

        return view('client.search', compact('results', 'query'));
    }
}
