<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $allowedFields = ['meja_id', 'nama', 'nama_makanan', 'jumlah', 'harga', 'notes', 'order_date'];
}
