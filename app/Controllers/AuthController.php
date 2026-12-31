<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\WishlistModel;
use App\Models\CartModel;

class AuthController extends BaseController
{
    public function signin()
    {
        if (session()->get('islogged_in')) {
            return redirect()->to(site_url('home'));
        }
        return view('SigninView');
    }

    public function auth()
    {
        $rules = [
            'user_email'    => 'required|valid_email',
            'user_password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user = $userModel->where('user_email', $this->request->getPost('user_email'))->first();

        if (!$user || !password_verify($this->request->getPost('user_password'), $user['user_password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password');
        }

        session()->set([
            'user_id'     => $user['user_id'],
            'islogged_in' => true,
        ]);

        // 1. Sync Session Wishlist to Database
        $wishlistModel = new WishlistModel();
        $sessionWishlist = session()->get('wishlist') ?? [];

        if (!empty($sessionWishlist)) {
            foreach ($sessionWishlist as $productId) {
                $exists = $wishlistModel->where('user_id', $user['user_id'])
                    ->where('product_id', $productId)
                    ->first();
                if (!$exists) {
                    $wishlistModel->insert([
                        'user_id'    => $user['user_id'],
                        'product_id' => $productId,
                    ]);
                }
            }
        }

        $allSavedItems = $wishlistModel->where('user_id', $user['user_id'])->findAll();
        session()->set('wishlist', array_column($allSavedItems, 'product_id'));

        // 2. Sync Session Cart to Database (if guest added items before signing in)
        $cartModel = new CartModel();
        $sessionCart = session()->get('cart') ?? []; // format: [product_id => quantity]

        if (!empty($sessionCart)) {
            foreach ($sessionCart as $productId => $qty) {
                $existingCartItem = $cartModel->where('user_id', $user['user_id'])
                    ->where('product_id', $productId)
                    ->first();

                if ($existingCartItem) {
                    $cartModel->update($existingCartItem['cart_id'], [
                        'quantity' => (int) $existingCartItem['quantity'] + (int) $qty,
                    ]);
                } else {
                    $cartModel->insert([
                        'user_id'    => $user['user_id'],
                        'product_id' => $productId,
                        'quantity'   => (int) $qty,
                    ]);
                }
            }
            session()->remove('cart');
        }

        $redirectUrl = session()->get('redirect_after_login') ?? site_url('home');
        session()->remove('redirect_after_login');

        return redirect()->to($redirectUrl);
    }

    public function signup()
    {
        if (session()->get('islogged_in')) {
            return redirect()->to(site_url('home'));
        }
        return view('SignUpView');
    }

    public function store()
    {
        $rules = [
            'user_name'        => 'required|alpha_numeric|min_length[1]|max_length[100]',
            'user_email'       => 'required|valid_email|is_unique[users.user_email]',
            'user_password'    => 'required|min_length[6]',
            'user_phone'       => 'required|numeric|min_length[10]|max_length[10]',
            'confirm_password' => 'required|matches[user_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $data = [
            'user_name'     => trim((string) $this->request->getPost('user_name')),
            'user_email'    => trim((string) $this->request->getPost('user_email')),
            'user_phone'    => $this->request->getPost('user_phone'),
            'user_password' => password_hash($this->request->getPost('user_password'), PASSWORD_DEFAULT),
        ];

        $userModel->save($data);

        return redirect()->to(site_url('signin'))->with('status', 'Registered successfully! Please sign in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}
