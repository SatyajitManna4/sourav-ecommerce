<?php namespace App\Controllers;
class WishlistController extends BaseController
{
    public function home()
    {
        return view('HomePageView');
    }

    public function WishList()
    {
        return view('WishListView');
    }
}