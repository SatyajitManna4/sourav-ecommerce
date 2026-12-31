<?php

namespace App\Controllers;

use App\Models\CartModel;

class AddtocartController extends BaseController
{
    protected CartModel $cartModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
    }

    // 1. Show Cart Page when Navbar "Cart" button is clicked
    public function index()
    {
        $userId = (int) session()->get('user_id');

        $cartItems = $this->cartModel
            ->select('carts.cart_id, carts.product_id, carts.quantity, products.product_name, products.product_price, products.product_imgurl')
            ->join('products', 'products.product_id = carts.product_id')
            ->where('carts.user_id', $userId)
            ->findAll();

        $grandTotal = 0;
        foreach ($cartItems as &$item) {
            $item['subtotal'] = (float) $item['product_price'] * (int) $item['quantity'];
            $grandTotal += $item['subtotal'];
        }
        unset($item);

        // Make sure your cart view file is at app/Views/cart/index.php
        // (or change 'cart/index' to your exact cart view filename)
        return view('AddtoCartView', [
            'cartItems'  => $cartItems,
            'grandTotal' => $grandTotal,
        ]);
    }

    // 2. Handle AJAX Add / Increase / Decrease from Dashboard
    public function updateQty()
    {
        $userId = (int) session()->get('user_id');
        if (! $userId) {
            return $this->response->setJSON([
                'status'   => 'unauthenticated',
                'redirect' => site_url('signin'),
                'csrf'     => csrf_hash(),
            ]);
        }

        $productId = (int) $this->request->getPost('product_id');
        $action    = $this->request->getPost('action'); // 'add', 'increase', or 'decrease'

        $existing = $this->cartModel
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        $newQty = 0;

        if ($action === 'add' || $action === 'increase') {
            if ($existing) {
                $newQty = (int) $existing['quantity'] + 1;
                $this->cartModel->update($existing['cart_id'], ['quantity' => $newQty]);
            } else {
                $newQty = 1;
                $this->cartModel->insert([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                    'quantity'   => $newQty,
                ]);
            }
        } elseif ($action === 'decrease' && $existing) {
            $newQty = (int) $existing['quantity'] - 1;
            if ($newQty > 0) {
                $this->cartModel->update($existing['cart_id'], ['quantity' => $newQty]);
            } else {
                $newQty = 0;
                $this->cartModel->delete($existing['cart_id']);
            }
        }

        // Recalculate total items in cart for the navbar badge
        $userCart  = $this->cartModel->where('user_id', $userId)->findAll();
        $cartCount = array_sum(array_column($userCart, 'quantity'));

        return $this->response->setJSON([
            'status'     => 'success',
            'item_qty'   => $newQty,
            'cart_count' => $cartCount,
            'csrf'       => csrf_hash(),
        ]);
    }

    // 3. Update quantity directly on the Cart Page
    public function update(int $cartId)
    {
        $userId   = (int) session()->get('user_id');
        $quantity = max(1, (int) $this->request->getPost('quantity'));

        $this->cartModel
            ->where('cart_id', $cartId)
            ->where('user_id', $userId)
            ->set(['quantity' => $quantity])
            ->update();

        return redirect()->to(site_url('cart'))->with('success', 'Cart quantity updated.');
    }

    // 4. Remove item on the Cart Page
    public function remove(int $cartId)
    {
        $userId = (int) session()->get('user_id');

        $this->cartModel
            ->where('cart_id', $cartId)
            ->where('user_id', $userId)
            ->delete();

        return redirect()->to(site_url('cart'))->with('success', 'Item removed from cart.');
    }
}
