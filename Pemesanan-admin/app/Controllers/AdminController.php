<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\AdminModel;

class AdminController extends Controller
{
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
            return redirect()->to('/admin/dashboard');
        } else {
            $session->setFlashdata('error', 'Username atau Password salah.');
            return redirect()->back();
        }
    }

    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/admin/login');
        }

        return view('admin/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
