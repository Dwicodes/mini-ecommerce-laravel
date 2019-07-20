<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CheckoutController extends Controller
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

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = $cartItems->sum('total');
        $taxRate = 0.11; // 11% tax
        $taxAmount = $subtotal * $taxRate;
        $shippingAmount = 15000; // Fixed shipping
        $total = $subtotal + $taxAmount + $shippingAmount;

        $user = Auth::user();

        return view('frontend.checkout.index', compact(
            'cartItems',
            'subtotal',
            'taxAmount',
            'shippingAmount',
            'total',
            'user'
        ));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cod,bank_transfer',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
            'shipping_state' => 'required|string',
            'shipping_postal_code' => 'required|string',
            'billing_same_as_shipping' => 'nullable|boolean',
            'billing_address' => 'required_if:billing_same_as_shipping,false|string',
            'billing_city' => 'required_if:billing_same_as_shipping,false|string',
            'billing_state' => 'required_if:billing_same_as_shipping,false|string',
            'billing_postal_code' => 'required_if:billing_same_as_shipping,false|string',
            'notes' => 'nullable|string',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        // Calculate totals
        $subtotal = $cartItems->sum('total');
        $taxRate = 0.11;
        $taxAmount = $subtotal * $taxRate;
        $shippingAmount = 15000;
        $total = $subtotal + $taxAmount + $shippingAmount;

        // Prepare addresses
        $shippingAddress = [
            'address' => $request->shipping_address,
            'city' => $request->shipping_city,
            'state' => $request->shipping_state,
            'postal_code' => $request->shipping_postal_code,
            'country' => 'Indonesia',
        ];

        $billingAddress = $request->billing_same_as_shipping 
            ? $shippingAddress 
            : [
                'address' => $request->billing_address,
                'city' => $request->billing_city,
                'state' => $request->billing_state,
                'postal_code' => $request->billing_postal_code,
                'country' => 'Indonesia',
            ];

        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'shipping_address' => $shippingAddress,
                'billing_address' => $billingAddress,
                'notes' => $request->notes,
            ]);

            // Create order items and update product stock
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku,
                    'product_price' => $cartItem->price,
                    'quantity' => $cartItem->quantity,
                    'product_options' => $cartItem->product_options,
                    'total' => $cartItem->total,
                ]);

                // Update product stock
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process order. Please try again.');
        }
    }

    public function success($orderId)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        return view('frontend.checkout.success', compact('order'));
    }

    public function invoice($orderId)
    {
        $order = Order::with(['orderItems.product', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        $pdf = Pdf::loadView('frontend.checkout.invoice', compact('order'));
        
        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }
}
