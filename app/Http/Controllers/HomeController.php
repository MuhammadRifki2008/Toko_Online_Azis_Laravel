<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data['nama'] = 'Muhammad Rifki';
        $data['role'] = 'Administrator';
        $data['products'] = [
            'Laptop',
            'Handphone',
            'Mie Ayam',
        ];
        return view('home', $data);
    }
}
