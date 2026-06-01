<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('details.product');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('id', $s);
            });
        }

        $orders = $query->latest()->paginate(15);
        $statuses = ['pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado'];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load('details.product', 'payment', 'coupon');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $order->update(['status' => $request->validated()['status']]);

        return back()->with('success', 'Estado actualizado a: ' . ucfirst($request->status));
    }

    public function verifyPayment(Request $request, Order $order)
    {
        if (!$order->payment) {
            return back()->with('error', 'Este pedido no tiene comprobante');
        }

        $order->payment->update(['verified' => true]);

        return back()->with('success', 'Pago verificado correctamente');
    }
}
