<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminInvitations extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 191],
            'role' => ['type' => 'VARCHAR', 'constraint' => 30],
            'token_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'expires_at' => ['type' => 'DATETIME'],
            'used_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true)->addUniqueKey('token_hash')->createTable('admin_invitations');
    }

    public function down()
    {
        $this->forge->dropTable('admin_invitations');
    }
}
