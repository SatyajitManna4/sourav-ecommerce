<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        //
        $data =[
            // [
            // 'product_id' =>1,
            // 'product_name' => 'shirt',
            // 'product_price' => 999,
            // 'product_imgurl' => 'https://m.media-amazon.com/images/I/51j7uuN1+gL.jpg'
            // ,'product_description' =>'good quality product.',
            // ],

            // [
            //     'product_id' =>2,
            //     'product_name' => 't-shirt',
            //     'product_price' => 999,
            //     'product_description' =>'good quality product.',
            //     'product_imgurl' => 'https://m.media-amazon.com/images/I/51j7uuN1+gL.jpg',
            // ],
            // [
            //     'product_id' =>3,
            //     'product_name' => 'jeans',
            //     'product_price' => 1299.99,
            //     'product_description' =>'good quality product.',
            //     'product_imgurl' => 'https://m.media-amazon.com/images/I/61dFcpPdJkL._AC_UL480_FMwebp_QL65_.jpg',
            // ],
             [
                'product_id' =>4,
                'product_name' => 'black jeans',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/51t76ewGTaL._SL1439_.jpg',
            ],
             [
                'product_id' =>5,
                'product_name' => 'sweat shirt',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/51CiKEGaGZL._SY879_.jpg',
            ],
            [
                'product_id' =>6,
                'product_name' => 'green oversized sweatshirt',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/61I2k7pSO5L._SY879_.jpg',
            ], 
            [
                'product_id' =>7,
                'product_name' => 'jacket',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/41Kw0X7pkEL.jpg',
            ],
            [
                'product_id' =>8,
                'product_name' => 'half shirt',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/71VsRu6e5zL._SY879_.jpg',
            ], 
            [
                'product_id' =>9,
                'product_name' => 'jeans',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/61dFcpPdJkL._AC_UL480_FMwebp_QL65_.jpg',
            ],
            [
                'product_id' => 10,
                'product_name' => 'jeans',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/61dFcpPdJkL._AC_UL480_FMwebp_QL65_.jpg',
            ],
            [
                'product_id' =>11,
                'product_name' => 'glooves',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/31xdIf2hJqL._SY300_SX300_QL70_FMwebp_.jpg',
            ],
            [
                'product_id' =>12,
                'product_name' => 'jeans',
                'product_price' => 1299.99,
                'product_description' =>'good quality product.',
                'product_imgurl' => 'https://m.media-amazon.com/images/I/61dFcpPdJkL._AC_UL480_FMwebp_QL65_.jpg',
            ],
            ];
            $this->db->table('products')->insertBatch($data);
    }
}
