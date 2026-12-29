<?php namespace App\Models;
use CodeIgniter\Model;
class ProductModel extends Model
{
    protected $primaryKey = 'product_id';
    protected $table = 'products';

    protected $allowedFields = [
        'product_id',
        'product_name',
        'product_price',
        'product_image',
        'product_description',
        'created_at',
        'updated_at',
        'deleted_at',
        'product_imgurl'
    ];
}