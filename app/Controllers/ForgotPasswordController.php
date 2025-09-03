<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ForgotPasswordController extends BaseController
{
    public function index()
    {
        // tampilkan form lupa password
        return view('auth/forgot_password');
    }

    public function send()
    {
        $email = $this->request->getPost('email');

        if (!$email) {
            return redirect()->back()->with('error', 'Email wajib diisi!');
        }

        // ⚡ simulasi saja (belum kirim email beneran)
        // kalau ada tabel users, bisa cek apakah email terdaftar
        // misal pakai UserModel

        return redirect()->back()->with('message', 'Link reset password sudah dikirim ke email Anda (dummy).');
    }
}
