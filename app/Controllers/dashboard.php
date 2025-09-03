<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // Redirect sesuai role
        $role = session()->get('role');
        if ($role == 'admin') {
            return redirect()->to('/dashboard/admin');
        } elseif ($role == 'bendahara') {
            return redirect()->to('/dashboard/bendahara');
        } else {
            return redirect()->to('/dashboard/user');
        }
    }

    public function admin()
    {
        return view('dashboard/admin', ['title' => 'Dashboard Admin']);
    }

    public function bendahara()
    {
        return view('dashboard/bendahara', ['title' => 'Dashboard Bendahara']);
    }

    public function user()
    {
        return view('dashboard/user', ['title' => 'Dashboard User']);
    }
}
