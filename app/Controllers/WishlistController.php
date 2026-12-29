<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;

class WishlistController extends BaseController
{
    public function home()
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();
        return view('HomePageView', $data);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        if (!$productId) {
            return redirect()->back()->with('error', 'Invalid product.');
        }

        // STEP 1: Always store in Session first
        $sessionWishlist = session()->get('wishlist') ?? [];
        if (!in_array($productId, $sessionWishlist)) {
            $sessionWishlist[] = $productId;
            session()->set('wishlist', $sessionWishlist);
        }

        // STEP 2: If logged in, immediately save session item to Database
        $userId = session()->get('user_id');
        if ($userId) {
            $wishlistModel = new WishlistModel();
            $exists = $wishlistModel->where('user_id', $userId)
                                    ->where('product_id', $productId)
                                    ->first();
                
            if ($exists)
                {
                    return redirect()->to(site_url('home'))->with('info', 'This item is already in your wishlist.');
                }

            if (!$exists) {
                $wishlistModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                ]);
            }
            return redirect()->to(site_url('home'))->with('success', 'Product saved to your wishlist!');
        }

        // If guest, keep in session and let them know it will sync on login
        return redirect()->to(site_url('home'))->with('success', 'Added to session wishlist! Log in to save permanently.');
    }

        public function WishList()
    {
        $userId = session()->get('user_id');

        // Require sign-in when clicking the WishList button
        if (!$userId) {
            session()->set('redirect_after_login', site_url('wishlist'));
            return redirect()->to(site_url('signin'))->with('error', 'Please sign in to view your wishlist.');
        }

        // Logged-in user: Fetch from Database & keep Session synced
        $wishlistModel = new WishlistModel();
        $data['wishlistItems'] = $wishlistModel->getUserWishlist($userId);
        session()->set('wishlist', array_column($data['wishlistItems'], 'product_id'));

        return view('WishListView', $data);
    }

    public function remove($productId)
    {
        $userId = session()->get('user_id');

        // 1. Remove from Session
        $sessionWishlist = session()->get('wishlist') ?? [];
        $sessionWishlist = array_diff($sessionWishlist, [$productId]);
        session()->set('wishlist', array_values($sessionWishlist));

        // 2. Remove from Database
        if ($userId) {
            $wishlistModel = new WishlistModel();
            $wishlistModel->where('user_id', $userId)
                          ->where('product_id', $productId)
                          ->delete();
                 }
                 return redirect()->to('wishlist')->with('success', 'Item removed from wishlist.');
    }
}
