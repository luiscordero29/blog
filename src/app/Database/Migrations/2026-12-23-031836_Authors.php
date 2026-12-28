<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Authors extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'author_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'display_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'password_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('author_id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('authors');
    }

    public function down()
    {
        $this->forge->dropTable('authors');
    }
}
