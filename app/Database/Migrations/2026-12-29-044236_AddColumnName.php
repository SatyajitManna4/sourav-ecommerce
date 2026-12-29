<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddColumnName extends Migration
{
    public function up()
    {
        //
        $field =[
            'product_imgurl'=>[
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
                'default' => null,

            ],
        ];
        $this->forge->addColumn('products' , $field);
    }

    public function down()
    {
        //
    }
}
