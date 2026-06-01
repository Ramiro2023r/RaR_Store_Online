<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddToCartRequest;
use App\Http\Requests\Web\UpdateCartRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as &$item) {
            $product = Product::active()->find($item['product_id']);
            if (!$product) {
                continue;
            }
            $item['product'] = $product;
            $price = $product->offer_price ?: $product->price;
            $item['price'] = $price;
            $item['subtotal'] = $price * $item['quantity'];
            $total += $item['subtotal'];
        }

        return view('web.cart.index', compact('cart', 'total'));
    }

    public function add(AddToCartRequest $request)
    {
        $product = Product::active()->findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
            if ($cart[$product->id]['quantity'] > $product->stock) {
                $cart[$product->id]['quantity'] = $product->stock;
            }
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'quantity' => min($request->quantity, $product->stock),
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax()) {
            $count = array_sum(array_column($cart, 'quantity'));
            return response()->json(['count' => $count, 'message' => 'Producto agregado al carrito']);
        }

        return redirect()->route('cart.index')->with('success', 'Producto agregado al carrito');
    }

    public function update(UpdateCartRequest $request)
    {
        $cart = session()->get('cart', []);

        if ($request->quantity < 1) {
            unset($cart[$request->product_id]);
        } else {
            $product = Product::find($request->product_id);
            if ($product) {
                $cart[$request->product_id]['quantity'] = min($request->quantity, $product->stock);
            }
        }

        session()->put('cart', $cart);

        if ($request->ajax()) {
            $count = array_sum(array_column($cart, 'quantity'));
            return response()->json(['count' => $count]);
        }

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado');
    }

    public function remove(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        if ($request->ajax()) {
            $count = array_sum(array_column($cart, 'quantity'));
            return response()->json(['count' => $count]);
        }

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito');
    }

    public function count()
    {
        $cart = session()->get('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        return response()->json(['count' => $count]);
    }
}
