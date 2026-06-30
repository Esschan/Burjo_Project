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
                'username'   => 'admin_utama',
                'email'      => 'admin@myburjo.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'burjo_admin',
                'email'      => 'burjoadmin@myburjo.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            // ===== GUEST / USER =====
            [
                'username'   => 'budi_user',
                'email'      => 'budi@gmail.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'siti_user',
                'email'      => 'siti@gmail.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'andi_user',
                'email'      => 'andi@gmail.com',
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => 'guest',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($data as $item) {
            $this->db->table('user')->insert($item);
        }

        // ===== TAMBAHAN DATA FAKER (25 User) =====
        $faker = \Faker\Factory::create('id_ID');
        
        for ($i = 0; $i < 25; $i++) {
            // Memastikan username minimal 6 karakter
            $username = $faker->unique()->userName;
            if (strlen($username) < 6) {
                $username .= $faker->randomNumber(3, true);
            }

            $this->db->table('user')->insert([
                'username'   => $username,
                'email'      => $faker->unique()->email,
                'password'   => password_hash('1234567', PASSWORD_DEFAULT),
                'role'       => $faker->randomElement(['admin', 'guest']),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
