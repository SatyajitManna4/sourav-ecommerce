<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeColumnName extends Migration
{
    public function up()
    {
        //
        $field =[
            'prduct_name' =>[
                'name' => 'product_name',
                'type' => 'VARCHAR',
                'constraint' => 150,
                'default' => null,
            ],
        ];
        $this->forge->modifyColumn('products' , $field);
    }

    public function down()
    {
        //
    }
}
