<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ApplyCouponRequest;
use App\Http\Requests\Web\CheckoutRequest;
use App\Http\Requests\Web\PaymentRequest;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío');
        }

        $items = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::active()->find($id);
            if (!$product) {
                continue;
            }
            $price = $product->offer_price ?: $product->price;
            $items[] = [
                'product' => $product,
                'price' => $price,
                'quantity' => $item['quantity'],
                'subtotal' => $price * $item['quantity'],
            ];
            $subtotal += $price * $item['quantity'];
        }

        $igvEnabled = Setting::getValue('igv_enabled') === 'true';
        $igvRate = (float) Setting::getValue('igv_rate', '18');
        $igv = $igvEnabled ? $subtotal * ($igvRate / 100) : 0;
        $total = $subtotal + $igv;

        $couponDiscount = 0;
        $coupon = null;
        if (session()->has('coupon')) {
            $coupon = Coupon::where('code', session('coupon'))->where('active', true)->first();
            if ($coupon) {
                $couponDiscount = $coupon->type === 'porcentaje'
                    ? $subtotal * ($coupon->value / 100)
                    : min($coupon->value, $subtotal);
                $total = $subtotal + $igv - $couponDiscount;
            }
        }

        return view('web.checkout.index', compact('items', 'subtotal', 'igv', 'total', 'coupon', 'couponDiscount'));
    }

    public function applyCoupon(ApplyCouponRequest $request)
    {
        $coupon = Coupon::where('code', $request->code)->where('active', true)->first();

        if (!$coupon) {
            return back()->with('error', 'Cupón inválido o inactivo');
        }

        session()->put('coupon', $coupon->code);
        return back()->with('success', 'Cupón aplicado correctamente');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Cupón eliminado');
    }

    public function store(CheckoutRequest $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío');
        }

        $validated = $request->validated();

        $items = [];
        $subtotal = 0;
        foreach ($cart as $id => $item) {
            $product = Product::active()->find($id);
            if (!$product || $product->stock < $item['quantity']) {
                return back()->with('error', "Stock insuficiente para: {$product->name}");
            }
            $price = $product->offer_price ?: $product->price;
            $items[] = [
                'product' => $product,
                'price' => $price,
                'quantity' => $item['quantity'],
                'subtotal' => $price * $item['quantity'],
            ];
            $subtotal += $price * $item['quantity'];
        }

        $igvEnabled = Setting::getValue('igv_enabled') === 'true';
        $igvRate = (float) Setting::getValue('igv_rate', '18');
        $igv = $igvEnabled ? $subtotal * ($igvRate / 100) : 0;
        $couponDiscount = 0;
        $couponId = null;

        if (session()->has('coupon')) {
            $coupon = Coupon::where('code', session('coupon'))->where('active', true)->first();
            if ($coupon) {
                $couponId = $coupon->id;
                $couponDiscount = $coupon->type === 'porcentaje'
                    ? $subtotal * ($coupon->value / 100)
                    : min($coupon->value, $subtotal);
            }
        }

        $total = $subtotal + $igv - $couponDiscount;

        $order = null;

        DB::transaction(function () use ($validated, $items, $subtotal, $igv, $couponDiscount, $couponId, $total, &$order) {
            $order = Order::create([
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'address' => $validated['address'],
                'notes' => $validated['notes'],
                'delivery_type' => $validated['delivery_type'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'coupon_id' => $couponId,
                'coupon_discount' => $couponDiscount,
                'total' => $total,
                'status' => 'pendiente',
            ]);

            foreach ($items as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }
        });

        session()->forget('cart');
        session()->forget('coupon');

        return redirect()->route('checkout.thankyou', $order);
    }

    public function thankyou(Order $order)
    {
        return view('web.checkout.thankyou', compact('order'));
    }

    public function payment(Order $order)
    {
        return view('web.checkout.payment', compact('order'));
    }

    public function storePayment(PaymentRequest $request, Order $order)
    {
        if ($order->payment) {
            return back()->with('error', 'Ya existe un comprobante para este pedido');
        }

        $path = $request->file('receipt_image')->store('payments', 'public');

        Payment::create([
            'order_id' => $order->id,
            'method' => $request->method,
            'receipt_image' => $path,
        ]);

        return redirect()->route('checkout.thankyou', $order)
            ->with('success', 'Comprobante subido correctamente. Pendiente de verificación.');
    }
}
