<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Admin extends Migration
{
    public function up()
    {
        $this->forge->addField([

    'id' => [
        'type'           => 'INT',
        'constraint'     => 10,
        'unsigned'       => true,
        'auto_increment' => true,
    ],

    'firstname' => [
        'type'       => 'VARCHAR',
        'constraint' => 10,
    ],

    'lastname' => [
        'type'       => 'VARCHAR',
        'constraint' => 10,
    ],

    'email' => [
        'type'       => 'VARCHAR',
        'constraint' => 50,
        'unique'     => true,
    ],

    'phone' => [
        'type'       => 'VARCHAR',
        'constraint' => 100,
    ],

    'password' => [
        'type'       => 'VARCHAR',
        'constraint' => 100,
    ],

    'user_type' => [
        'type'       => 'ENUM',
        'constraint' => ['admin', 'user'],
        'default'    => 'user',
    ],

    'created_at' => [
        'type' => 'DATETIME',
        'null' => true,
    ],

    'updated_at' => [
        'type' => 'DATETIME',
        'null' => true,
    ],

]);


        $this->forge->addKey('id', true);
        $this->forge->createTable('admin', true);
    }

    public function down()
    {
        $this->forge->dropTable('admin', true);
    }
}
