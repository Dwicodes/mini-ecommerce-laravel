<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $total = $cartItems->sum('total');

        return view('frontend.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'product_options' => 'nullable|array',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check stock
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        try {
            Cart::addToCart(
                Auth::id(),
                $request->product_id,
                $request->quantity,
                $request->product_options ?? []
            );

            return back()->with('success', 'Product added to cart successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to add product to cart.');
        }
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check if cart belongs to current user
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        // Check stock
        if ($cart->product->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated successfully!');
    }

    public function remove(Cart $cart)
    {
        // Check if cart belongs to current user
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        $cart->delete();

        return back()->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Cart cleared successfully!');
    }

    public function getCartCount()
    {
        $count = Cart::getCartItemsCount(Auth::id());
        return response()->json(['count' => $count]);
    }
}
