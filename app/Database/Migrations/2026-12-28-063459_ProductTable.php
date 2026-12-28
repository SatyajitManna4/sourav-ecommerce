<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class ProductTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'product_id' =>[
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true,
            ],

            'prduct_name' =>[
                'type' => 'VARCHAR',
                'constraint' => 150,
                'default' => null,
            ],

            'product_price' =>[
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            
            'product_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],

            'product_description' =>[
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' =>[
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
                'null' => false,
            ],

            'updated_at' =>[
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
                'null' => false,
            ],

            'deleted_at' =>[
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
                'null' => false,
            ],

        ]);

        $this->forge->addKey('product_id' , true);
        $this->forge->createTable('products');

    }

    public function down()
    {
        //
    }
}


