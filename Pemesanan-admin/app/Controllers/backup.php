<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\OrderModel;
use CodeIgniter\Controller;

class OrderController extends Controller
{
    public function index()
    {
        return view('enter_details');
    }

    public function startOrder()
    {
        $session = session();
        $nama = $this->request->getPost('nama');
        $mejaId = $this->request->getPost('meja_id');
        $password = $this->request->getPost('password');
        
        // Cek apakah ada data keranjang untuk nama, meja_id, dan password ini yang belum di-checkout
        $cartModel = new CartModel();
        $existingCart = $cartModel->where('meja_id', $mejaId)->where('nama', $nama)->where('password', $password)->first();
        
        if ($existingCart) {
            // Jika ada, gunakan customer_id yang sudah ada
            $customerId = $existingCart['customer_id'];
        } else {
            // Jika tidak ada, buat customer_id baru
            $customerId = uniqid('customer_');
        }

        $session->set('meja_id', $mejaId);
        $session->set('nama', $nama);
        $session->set('password', $password); // Set password in session
        $session->set('customer_id', $customerId);

        return view('order_form', ['meja_id' => $mejaId, 'nama' => $nama, 'customer_id' => $customerId]);
    }

    public function addToCart()
    {
        $session = session();
        $mejaId = $session->get('meja_id');
        $nama = $session->get('nama');
        $password = $session->get('password'); // Get password from session
        $customerId = $session->get('customer_id');

        $orderData = [
            'meja_id' => $mejaId,
            'nama' => $nama,
            'password' => $password, // Include password in cart data
            'customer_id' => $customerId,
            'nama_makanan' => $this->request->getPost('nama_makanan'),
            'jumlah' => $this->request->getPost('jumlah'),
            'harga' => $this->request->getPost('harga')
        ];

        $cartModel = new CartModel();
        $cartModel->insert($orderData);

        return redirect()->to('/order/showCart/' . $mejaId . '/' . $customerId);
    }

    public function showCart($mejaId, $customerId)
    {
        $cartModel = new CartModel();
        $data['meja_id'] = $mejaId;
        $data['customer_id'] = $customerId;
        $data['nama'] = session()->get('nama'); // Get the name from session
        $data['cart'] = $cartModel->where('meja_id', $mejaId)->where('customer_id', $customerId)->findAll();
        return view('cart_view', $data);
    }

    public function checkout($mejaId, $customerId)
    {
        $cartModel = new CartModel();
        $orderModel = new OrderModel();
        $cart = $cartModel->where('meja_id', $mejaId)->where('customer_id', $customerId)->findAll();

        if ($cart) {
            foreach ($cart as $order) {
                $orderData = [
                    'meja_id' => $mejaId,
                    'nama' => $order['nama'],
                    'nama_makanan' => $order['nama_makanan'],
                    'jumlah' => $order['jumlah'],
                    'harga' => $order['harga']
                ];
                $orderModel->insert($orderData);
            }

            // Path to orders.txt file
            $filePath = WRITEPATH . 'uploads/orders.txt';
            $file = fopen($filePath, 'a');

            foreach ($cart as $order) {
                $orderLine = $mejaId . ',' . 
                            $order['nama'] . ',' . 
                            $order['nama_makanan'] . ',' . 
                            $order['jumlah'] . ',' . 
                            $order['harga'] . ',' . 
                            $order['created_at'] . PHP_EOL;
                fwrite($file, $orderLine);
            }

            fclose($file);

            $cartModel->where('meja_id', $mejaId)->where('customer_id', $customerId)->delete();
        }

        return redirect()->to('/order');
    }

    public function orderForm()
    {
        $session = session();
        $mejaId = $session->get('meja_id');
        $nama = $session->get('nama');
        $customerId = $session->get('customer_id');
        return view('order_form', ['meja_id' => $mejaId, 'nama' => $nama, 'customer_id' => $customerId]);
    }
}


//<h4 class="text-center">Form Pemesanan untuk Meja <?= $meja_id ?>, Nama: <?= $nama ?></h4>
<br>
    <div class="container">
    <div class="table-responsive small">
    <table class="table table-striped table-sm">
        <thead>
        <tr>
            <th>Nama Makanan</th>
            <th>Jumlah</th>
            <th>Harga</th>
        </tr>
        </thead>
        <tbody>
        <?php if (isset($cart)) : ?>
            <?php foreach ($cart as $item) : ?>
                <tr>
                    <td><?= $item['nama_makanan'] ?></td>
                    <td><?= $item['jumlah'] ?></td>
                    <td><?= $item['harga'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
        </table>
        <a href="<?= base_url('/order/checkout/' . $meja_id . '/' . $customer_id) ?>"><button>Checkout</button></a>
        <a href="<?= base_url('/order/form') ?>"><button>Tambah Pesanan</button></a>
    </div>
    </div> 
