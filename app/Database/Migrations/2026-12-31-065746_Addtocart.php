<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class Addtocart extends Migration
{
    public function up()
    {
        //
        $this->forge->addField(
            [
                'cart_id' =>[
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],

                'user_id' =>[
                    'type' =>'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],

                'product_id' =>[
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],

                'quntity' =>[
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'default' => 1,
                ],

                'created_at' =>[
                'type'=> 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),

                 ],

            ]
        );

        $this->forge->addKey('cart_id' , true);
        $this->forge->addUniqueKey(['user_id' , 'product_id']);

        $this->forge->addForeignKey('user_id' , 'users' , 'user_id' , 'CASCADE' );
        $this->forge->addForeignKey('product_id' , 'products' , 'product_id' , 'CASCADE');

        $this->forge->createTable('carts',true);

    }

    public function down()
    {
        //
    }
}
