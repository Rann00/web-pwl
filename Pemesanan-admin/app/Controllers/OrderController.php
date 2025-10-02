<?php 

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\AdminModel;
use CodeIgniter\Controller;

class OrderController extends Controller
{
    public function index()
    {
        return view('enter_details');
    }

    public function login()
    {
        return view('enter_details');
    }

    public function authenticate()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            $session->set('isLoggedIn', true);
            $session->set('admin_id', $admin['id']);
            return redirect()->to('/order/dashboard');
        } else {
            $session->setFlashdata('error', 'Username atau Password salah.');
            return redirect()->back();
        }
    }

    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/order/login');
        }

        return view('admin/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/order/login');
    }

    private function checkAdminLogin()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/order/login')->send();
        }
    }

    public function startOrder()
    {
        $this->checkAdminLogin();

        $session = session();
        $nama = $this->request->getPost('nama');
        $mejaId = $this->request->getPost('meja_id');
        $password = $this->request->getPost('password');

        $cartModel = new CartModel();
        $existingCart = $cartModel->where('meja_id', $mejaId)->where('nama', $nama)->where('password', $password)->first();

        if ($existingCart) {
            $customerId = $existingCart['customer_id'];
        } else {
            $customerId = uniqid('customer_');
        }

        $session->set('meja_id', $mejaId);
        $session->set('nama', $nama);
        $session->set('password', $password);
        $session->set('customer_id', $customerId);

        return view('order_form', ['meja_id' => $mejaId, 'nama' => $nama, 'customer_id' => $customerId]);
    }

    public function addToCart()
    {
        $this->checkAdminLogin();

        $session = session();
        $mejaId = $session->get('meja_id');
        $nama = $session->get('nama');
        $password = $session->get('password');
        $customerId = $session->get('customer_id');

        $orderData = [
            'meja_id' => $mejaId,
            'nama' => $nama,
            'password' => $password,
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
        $this->checkAdminLogin();

        $cartModel = new CartModel();
        $data['meja_id'] = $mejaId;
        $data['customer_id'] = $customerId;
        $data['nama'] = session()->get('nama');
        $data['cart'] = $cartModel->where('meja_id', $mejaId)->where('customer_id', $customerId)->findAll();
        return view('cart_view', $data);
    }

    public function checkoutSelected($mejaId, $customerId)
    {
        $this->checkAdminLogin();

        $selectedItems = $this->request->getPost('selected_items');
        $notes = $this->request->getPost('notes');
        $cartModel = new CartModel();
        $orderModel = new OrderModel();

        if ($selectedItems) {
            foreach ($selectedItems as $itemId) {
                $order = $cartModel->find($itemId);
                $orderData = [
                    'meja_id' => $order['meja_id'],
                    'nama' => $order['nama'],
                    'nama_makanan' => $order['nama_makanan'],
                    'jumlah' => $order['jumlah'],
                    'harga' => $order['harga'],
                    'notes' => $notes[$itemId] ?? '' // Catatan hanya dimasukkan saat checkout
                ];
                $orderModel->insert($orderData);

                $filePath = WRITEPATH . 'uploads/orders.txt';
                $file = fopen($filePath, 'a');
                $orderLine = $order['meja_id'] . ',' . 
                             $order['nama'] . ',' . 
                             $order['nama_makanan'] . ',' . 
                             $order['jumlah'] . ',' . 
                             $order['harga'] . ',' . 
                             ($notes[$itemId] ?? '') . ',' . 
                             $order['created_at'] . PHP_EOL;
                fwrite($file, $orderLine);
                fclose($file);

                $cartModel->delete($itemId);
            }
        }

        return redirect()->to('/order/form');
    }

    public function orderForm()
    {
        $this->checkAdminLogin();

        $session = session();
        $mejaId = $session->get('meja_id');
        $nama = $session->get('nama');
        $customerId = $session->get('customer_id');
        return view('order_form', ['meja_id' => $mejaId, 'nama' => $nama, 'customer_id' => $customerId]);
    }

    public function deleteSelected($mejaId, $customerId)
    {
        $this->checkAdminLogin();

        $selectedItems = $this->request->getPost('selected_items');
        $cartModel = new CartModel();

        if ($selectedItems) {
            foreach ($selectedItems as $itemId) {
                $cartModel->delete($itemId);
            }
        }

        return redirect()->to('/order/showCart/' . $mejaId . '/' . $customerId);
    }
}

