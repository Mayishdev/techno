<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CustomOrder;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    
    public function addToCart(Request $request, $productId)
    {
        Cart::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $productId],
            ['quantity' => \DB::raw('quantity + 1')]
        );

        return back()->with('success', 'Added to cart!');
    }

    // Submit a custom order inquiry
    public function requestCustom(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string',
            'requirements' => 'required|string'
        ]);

        CustomOrder::create([
            'user_id' => Auth::id(),
            'item_name' => $request->item_name,
            'requirements' => $request->requirements,
        ]);

        return back()->with('success', 'Custom order request sent!');
    }
}
