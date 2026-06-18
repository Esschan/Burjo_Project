<?php

namespace App\Controllers;

use App\Models\ProductModel; 
class Home extends BaseController
{
    protected $productModel;

    function __construct(){
    $this->productModel = new ProductModel();
}

    public function index(): string
    {
        //return view('welcome_message');
        //return view('halaman_pertama');
       return view('v_home', [
	'products' => $this->productModel->findAll()
]);
    }
}
