<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        //
        $data =[
            [
            'product_id' =>1,
            'product_name' => 'shirt',
            'product_price' => 999,
            'product_imgurl' => 'https://m.media-amazon.com/images/I/51j7uuN1+gL.jpg'
            ,'product_description' =>'good quality product.',
            ],

            [
                'product_id' =>2,
                'product_name' => 't-shirt',
                'product_price' => 999,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/51j7uuN1+gL.jpg',
            ],
            [
                'product_id' =>3,
                'product_name' => 'jeans',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/61dFcpPdJkL._AC_UL480_FMwebp_QL65_.jpg',
            ]
            ];
            $this->db->table('products')->insertBatch($data);
    }
}
