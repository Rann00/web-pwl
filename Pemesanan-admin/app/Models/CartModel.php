<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['meja_id', 'nama', 'customer_id', 'nama_makanan', 'jumlah', 'harga', 'password', 'created_at'];

}
