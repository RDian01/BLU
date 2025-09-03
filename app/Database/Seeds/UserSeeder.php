<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'     => 'admin',
        ];
[
                'username' => 'bendahara',
                'password' => password_hash('bendahara123', PASSWORD_DEFAULT),
                'role'     => 'bendahara',
            ];
            [
                'username' => 'user',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role'     => 'user',
            ];
        // insert ke tabel users
        $this->db->table('users')->insert($data);
    }
}
