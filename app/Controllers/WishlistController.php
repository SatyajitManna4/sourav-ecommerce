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

    $userId = session()->get('user_id');
    if ($userId) {
        $wishlistModel = new WishlistModel();
        $savedItems = $wishlistModel->where('user_id', $userId)->findAll();
        session()->set('wishlist', array_column($savedItems, 'product_id'));
    }

    return view('HomePageView', $data);
}


    public function toggle()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $productId = (int) $this->request->getPost('product_id');
        if (!$productId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid product.',
                'csrf'    => csrf_hash()
            ]);
        }

        $sessionWishlist = session()->get('wishlist') ?? [];
        $userId          = session()->get('user_id');
        $wishlistModel   = $userId ? new WishlistModel() : null;


        if (in_array($productId, $sessionWishlist)) {
            $sessionWishlist = array_values(array_diff($sessionWishlist, [$productId]));
            session()->set('wishlist', $sessionWishlist);

            if ($userId) {
                $wishlistModel->where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->delete();
            }

            return $this->response->setJSON([
                'status'  => 'removed',
                'count'   => count($sessionWishlist),
                'message' => 'Removed from wishlist',
                'csrf'    => csrf_hash()
            ]);
        }


        $sessionWishlist[] = $productId;
        session()->set('wishlist', $sessionWishlist);

        if ($userId) {
            $exists = $wishlistModel->where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();
            if (!$exists) {
                $wishlistModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                ]);
            }
        }

        return $this->response->setJSON([
            'status'  => 'added',
            'count'   => count($sessionWishlist),
            'message' => $userId ? 'Saved to your wishlist!' : 'Added to session wishlist!',
            'csrf'    => csrf_hash()
        ]);
    }

    public function WishList()
    {
        $userId = session()->get('user_id');

        if ($userId) {
            $wishlistModel = new WishlistModel();
            $data['wishlistItems'] = $wishlistModel->getUserWishlist($userId);
            session()->set('wishlist', array_column($data['wishlistItems'], 'product_id'));
        } else {
            $sessionWishlist = session()->get('wishlist') ?? [];
            if (!empty($sessionWishlist)) {
                $productModel = new ProductModel();
                $data['wishlistItems'] = $productModel->whereIn('product_id', $sessionWishlist)->findAll();
            } else {
                $data['wishlistItems'] = [];
            }
        }

        return view('WishListView', $data);
    }


    public function remove($productId)
    {
        $userId = session()->get('user_id');

        $sessionWishlist = session()->get('wishlist') ?? [];
        $sessionWishlist = array_diff($sessionWishlist, [$productId]);
        session()->set('wishlist', array_values($sessionWishlist));

        if ($userId) {
            $wishlistModel = new WishlistModel();
            $wishlistModel->where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();
        }

        return redirect()->to('wishlist')->with('success', 'Item removed from wishlist.');
    }
}
