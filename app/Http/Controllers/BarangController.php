<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = \App\Models\Barang::all();
        return view('welcome', ['barangs' => $barangs]);
    }
}
