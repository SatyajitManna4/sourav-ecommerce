<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class UserTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'user_id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true,
            ],

            'user_name' => [
                'type' => 'VARCHAR',
                'constraint' =>100,
                'null' => false,
            ],

            'user_email' =>[
                'type' => 'VARCHAR',
                'constraint' =>100,
                'unique' => true,

            ],

            'user_phone' =>[
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],

            'user_password' =>[
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],

            'created_at' =>[
                'type' => 'DATETIME',
                'DEFAULT' => new RawSql('CURRENT_TIMESTAMP'),
                'null' => false,
            ],

            'updated_at' =>[
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
                'null' => false,
            ],

            'deleted_at' =>[
                'type'=> 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
                'null' > true,    
            ]
        ]);

        $this->forge->addKey('user_id' , true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        //
    }
}
