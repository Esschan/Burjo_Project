<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Mie Goreng',
                'harga'      => 10000,
                'jumlah'     => 20,
                'foto'       => 'mie_goreng.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Nasi Uduk',
                'harga'      => 10000,
                'jumlah'     => 20,
                'foto'       => 'nasi_uduk.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Nasi Dadar',
                'harga'      => 12000,
                'jumlah'     => 15,
                'foto'       => 'nasi_dadar.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Es Teh',
                'harga'      => 5000,
                'jumlah'     => 50,
                'foto'       => 'esteh.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($data as $item) {
            $this->db->table('product')->insert($item);
        }
    }
}
