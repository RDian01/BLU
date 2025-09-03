<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller; // Pastikan ini di-import

class Auth extends BaseController // Menggunakan BaseController yang sudah ada
{
    public function index()
    {
        // Jika sudah login, arahkan ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
//echo "Selamat Datang di aplikasi BLU STTT Bandung";
        }
        return view('auth/login');
    }

    public function process()
    {
        $session = session();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // Cek password hash
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'user_id'   => $user['id'],
                    'username'  => $user['username'],
		    'role'     => $user['role'],
                    'logged_in' => true,
                ];
                $session->set($sessionData);

                switch ($user['role']) {
                    case 'admin':
                        return redirect()->to('/dashboard/admin');
                    case 'bendahara':
                        return redirect()->to('/dashboard/bendahara');
                    case 'mahasiswa':
                        return redirect()->to('/dashboard/user');
                    default:
                        return redirect()->to('/dashboard');
                }

            } else {
                $session->setFlashdata('error', 'Password salah.');
                return redirect()->to('/login')->withInput(); // Kembali ke form dengan input sebelumnya
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to('/login')->withInput(); // Kembali ke form dengan input sebelumnya
        }
    }

    public function logout()
    {
        session()->destroy();
	return redirect()->to('/login');
    }
}
