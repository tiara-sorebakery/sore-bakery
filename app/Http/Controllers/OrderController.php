<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'note' => 'nullable|string',
            'payment_method' => 'required|in:cod,transfer,qris',
            'items' => 'required|string',
        ]);

        $items = json_decode($data['items'], true);

        if (!is_array($items) || empty($items)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;
        $rows = [];

        foreach ($items as $item) {
            $product = Product::find($item['id'] ?? null);

            if (!$product) {
                continue;
            }

            $qty = max(1, (int) ($item['qty'] ?? 1));

            if ($product->stock < $qty) {
                return back()->with('error', 'Stok ' . $product->name . ' tinggal ' . $product->stock . ', kurangi jumlahnya ya.');
            }

            $total += $product->price * $qty;

            $rows[] = [
                'product' => $product,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
            ];
        }

        if (empty($rows)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'note' => $data['note'] ?? null,
            'payment_method' => $data['payment_method'],
            'total' => $total,
            'status' => 'baru',
        ]);

        foreach ($rows as $row) {
            $row['product']->decrement('stock', $row['qty']);
            unset($row['product']);
            $order->items()->create($row);
        }

        return redirect('/')->with('success', 'Pesanan berhasil dikirim. Terima kasih!');
    }

    public function track(Request $request)
    {
        $phone = trim((string) $request->query('phone', ''));
        $orders = collect();

        if ($phone !== '') {
            $orders = Order::with('items')
                ->where('phone', $phone)
                ->latest()
                ->get();
        }

        return view('cek-pesanan', compact('phone', 'orders'));
    }

    public function index()
    {
        $orders = Order::with('items')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai,dibatalkan',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan diubah.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Pesanan dihapus.');
    }
}