<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('pos', compact('products'));
    }

    public function addProductToCart(Request $request)
    {
        $product = Product::find($request->product_id);
        $cart = session()->get('cart', []);
        $cart[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
        ];
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully.');
    }

    public function removeProductFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product removed from cart successfully.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $product) {
            $total += $product['price'] * $product['quantity'];
        }
        return view('checkout', compact('cart', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);
        foreach ($cart as $product) {
            $transaction = new Transaction();
            $transaction->customer_id = $request->customer_id;
            $transaction->product_id = $product['id'];
            $transaction->quantity = $product['quantity'];
            $transaction->price = $product['price'];
            $transaction->total = $product['price'] * $product['quantity'];
            $transaction->save();
            $financial = new Financial();
            $financial->transaction_id = $transaction->id;
            $financial->amount = $transaction->total;
            $financial->description = 'POS Checkout';
            $financial->save();
            $salesReport = new SalesReport();
            $salesReport->product_id = $product['id'];
            $salesReport->quantity = $product['quantity'];
            $salesReport->total = $product['price'] * $product['quantity'];
            $salesReport->save();
        }
        session()->forget('cart');
        return redirect()->route('dashboard')->with('success', 'Checkout processed successfully.');
    }
}
