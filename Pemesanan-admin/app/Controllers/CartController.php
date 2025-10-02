<?php

namespace App\Controllers;

use App\Models\CartModel;

class CartController extends BaseController
{
    public function index()
    {
        $cartModel = new CartModel();
        $data['carts'] = $cartModel->findAll();

        return view('cart_list', $data);
    }
}
