<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // ===== ADMIN =====
            [
                'username'   => 'admin',
                'email'      => 'admin@myburjo.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'burjo_admin',
                'email'      => 'burjoadmin@myburjo.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            // ===== GUEST / USER =====
            [
                'username'   => 'budi',
                'email'      => 'budi@gmail.com',
                'password'   => password_hash('user1234', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'siti',
                'email'      => 'siti@gmail.com',
                'password'   => password_hash('user1234', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'andi',
                'email'      => 'andi@gmail.com',
                'password'   => password_hash('user1234', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($data as $item) {
            $this->db->table('user')->insert($item);
        }
    }
}
