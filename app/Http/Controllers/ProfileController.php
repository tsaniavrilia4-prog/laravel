<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $nama = "Tsani Avrilia Nadzifa";
        $email = "tsaniavrilia4@gmail.com";
        $bio = "keep fighting.";
        return view('profile', compact('nama', 'email', 'bio'));

    }
    
}
