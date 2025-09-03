<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard/index');
    }

    public function admin()
    {
        return view('dashboard/admin');
    }

    public function bendahara()
    {
        return view('dashboard/bendahara');
    }

    public function mahasiswa()
    {
        return view('dashboard/mahasiswa');
    }
}
