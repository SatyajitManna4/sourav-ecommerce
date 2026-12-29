<?php namespace App\Models;
use CodeIgniter\Model;
class WishlistModel extends Model
{
    protected $table         = 'wishlists';
    protected $primaryKey    = 'wishlist_id'; // Change to 'id' if your primary key is named 'id'
    protected $allowedFields = ['user_id', 'product_id', 'created_at'];

   public function getUserWishlist($userId)
{
    // 1. Get all product IDs from the user's wishlist
    $productIds = $this->where('user_id', $userId)->findColumn('product_id');

    // Return empty array immediately if wishlist is empty
    if (empty($productIds)) {
        return [];
    }

    // 2. Fetch those products using ProductModel
    $productModel = new ProductModel();
    return $productModel->whereIn('product_id', $productIds)->findAll();
}

}