<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function customer()
    {
        
        $products = Product::all(); 
        
        
        return view('dashboard.customer', compact('products'));
    }

    public function shopOwner()
    {
       $products = \App\Models\Product::all();
    

    $orders = \App\Models\Cart::with(['user', 'product'])->get();
    $customInquiries = \App\Models\CustomOrder::with('user')->orderBy('created_at', 'desc')->get();

    return view('dashboard.shop', compact('products', 'orders', 'customInquiries'));
    }

    public function admin()
    {
        return view('dashboard.admin');
    }
}