<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.menu')->get();
        return view('pesanan.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number'  => 'required|integer',
            'menu_id'       => 'required|array',
            'menu_id.*'     => 'exists:menus,id',
            'quantity'      => 'required|array',
            'quantity.*'    => 'integer|min:1',
        ]);

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number'  => $request->table_number,
            'total_price'   => 0,
        ]);

        $totalPrice = 0;
        foreach ($request->menu_id as $index => $menuId) {
            $menu = Menu::findOrFail($menuId);
            $quantity = $request->quantity[$index];
            $subtotal = $menu->price * $quantity;

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id'  => $menuId,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            $totalPrice += $subtotal;
        }

        $order->update(['total_price' => $totalPrice]);

        return redirect()->route('pesanan.index')
                         ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);
        return view('pesanan.show', compact('order'));
    }

    public function edit(string $id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);
        $menus = Menu::all();
        return view('pesanan.edit', compact('order', 'menus'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number'  => 'required|integer',
            'menu_id'       => 'required|array',
            'menu_id.*'     => 'exists:menus,id',
            'quantity'      => 'required|array',
            'quantity.*'    => 'integer|min:1',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'customer_name' => $request->customer_name,
            'table_number'  => $request->table_number,
        ]);

        // Hapus semua item lama
        $order->orderItems()->delete();

        $totalPrice = 0;
        foreach ($request->menu_id as $index => $menuId) {
            $menu = Menu::findOrFail($menuId);
            $quantity = $request->quantity[$index];
            $subtotal = $menu->price * $quantity;

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id'  => $menuId,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            $totalPrice += $subtotal;
        }

        $order->update(['total_price' => $totalPrice]);

        return redirect()->route('pesanan.index')
                         ->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->orderItems()->delete();
        $order->delete();

        return redirect()->route('pesanan.index')
                         ->with('success', 'Pesanan berhasil dihapus.');
    }
}