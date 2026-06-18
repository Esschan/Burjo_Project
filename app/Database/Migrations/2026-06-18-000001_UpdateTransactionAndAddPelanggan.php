<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTransactionAndAddPelanggan extends Migration
{
    public function up()
    {
        // 1. Modifikasi tabel transaction: hapus alamat, tambah kolom baru
        $this->forge->modifyColumn('transaction', [
            'alamat' => [
                'name'       => 'tipe_order',
                'type'       => 'ENUM',
                'constraint' => ['makan_sini', 'bungkus'],
                'null'       => FALSE,
                'default'    => 'makan_sini',
            ],
        ]);

        $this->forge->addColumn('transaction', [
            'nomor_meja' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => TRUE,
                'after'      => 'tipe_order',
            ],
            'atas_nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => TRUE,
                'after'      => 'nomor_meja',
            ],
        ]);

        // 2. Buat tabel pelanggan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => TRUE,
                'auto_increment' => TRUE,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => FALSE,
            ],
            'no_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => TRUE,
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => TRUE,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => TRUE,
                'comment'    => 'link ke tabel user jika pelanggan punya akun',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => TRUE,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => TRUE,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => TRUE,
            ],
        ]);
        $this->forge->addKey('id', TRUE);
        $this->forge->createTable('pelanggan');
    }

    public function down()
    {
        // Kembalikan kolom transaction
        $this->forge->modifyColumn('transaction', [
            'tipe_order' => [
                'name' => 'alamat',
                'type' => 'TEXT',
                'null' => FALSE,
            ],
        ]);
        $this->forge->dropColumn('transaction', ['nomor_meja', 'atas_nama']);

        // Drop tabel pelanggan
        $this->forge->dropTable('pelanggan');
    }
}
