<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'cart_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'product_id', 'quantity'];

    // protected $useTimestamps = true;
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';

    public function getUserCart(int $userId): array
    {
        return $this->select('carts.cart_id, carts.product_id, carts.quantity, products.product_name, products.product_price, products.product_imgurl, (carts.quantity * products.product_price) AS subtotal')
            ->join('products', 'products.product_id = carts.product_id')
            ->where('carts.user_id', $userId)
            ->findAll();
    }
    
}
