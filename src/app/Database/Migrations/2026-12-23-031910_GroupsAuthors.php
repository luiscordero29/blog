<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class GroupsAuthors extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'group_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'author_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        // La combinación evita agregar dos veces un autor al mismo grupo.
        $this->forge->addKey(['group_id', 'author_id'], true);

        $this->forge->addForeignKey(
            'group_id',
            'groups',
            'group_id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'author_id',
            'authors',
            'author_id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('groups_authors');
    }

    public function down()
    {
        $this->forge->dropTable('groups_authors');
    }
}
