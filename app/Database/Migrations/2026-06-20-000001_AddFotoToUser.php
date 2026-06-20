<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToUser extends Migration
{
    public function up()
    {
        $this->forge->addColumn('user', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'role',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('user', 'foto');
    }
}
