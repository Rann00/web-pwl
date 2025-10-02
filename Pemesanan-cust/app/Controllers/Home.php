<?php

namespace App\Controllers;
use App\Models\M_order;


class Home extends BaseController
{   
    protected $mOrder;

    function __construct()
    {
        $this->mOrder = new M_order();
    }
    public function order(): string
    {
        if($_POST){
            $dataPost["nama_customer"]= $this->request->getVar("nama_customer");
            $dataPost["kategori"]= $this->request->getVar("kategori");
            $dataPost["nama_product"]= $this->request->getVar("nama_product");
            $tambah = $this->mOrder->add($dataPost);
            // print_r($dataPost);
        }
        return 
        
        view('page-order.php')
        
        ;
    }
}
