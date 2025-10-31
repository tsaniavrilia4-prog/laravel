<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    function index() {
        $nama = "Tsani Avrilia Nadzifa";
        $status = "true";
        return view('halo', compact('nama', 'status'));
    }
}
