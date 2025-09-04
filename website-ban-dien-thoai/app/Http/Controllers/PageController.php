<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{

    /**
     * Display the advantages page.
     *
     * @return \Illuminate\View\View
     */
    public function uuDiem()
    {
        return view('client.uudiem.index');
    }

    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function lienHe()
    {
        return view('client.lienhe.index');
    }

    /**
     * Display the policy page.
     *
     * @return \Illuminate\View\View
     */
    public function chinhSach()
    {
        return view('client.chinhsach.index');
    }
}