<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class WishlistTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'wishlist_id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true,
            ],

            'user_id' =>[
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
            ],

            'product_id' =>[
                'type' => 'INT',
                'unsigned' => true,
                'null' => false, 
            ],

            'created_at' =>[
                'type'=> 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]

        ]);
            $this->forge->addKey('wishlist_id', true);
            $this->forge->addUniqueKey(['user_id' , 'product_id']);
            $this->forge->addForeignKey('user_id', 'users' , 'user_id' , 'CASCADE');
            $this->forge->addForeignKey('product_id' , 'products' , 'product_id' , 'CASCADE');
            $this->forge->createTable('wishlists');
    }

    public function down()
    {
        //
    }
}
