<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $email = 'admin@agrohub.com';

        // Cek apakah akun Admin sudah ada
        $existing = $this->db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($existing) {
            echo "Akun Admin sudah tersedia.\n";
            return;
        }

        $this->db->table('users')->insert([
            'nama'       => 'Administrator AGROHUB',
            'email'      => $email,
            'password'   => password_hash('AdminAgrohub2026!', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        echo "Akun Admin berhasil dibuat.\n";
    }
}
