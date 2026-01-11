<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::orderBy('date_added', 'desc')->get();
        return view('index', ['products' => $products]);
    }
}
