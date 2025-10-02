<?php

namespace App\Controllers;

use App\Models\OrderModel;

class LaporanController extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $data['orders'] = $orderModel->findAll();

        return view('laporan', $data);
    }
}
