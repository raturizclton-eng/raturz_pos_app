<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();
        return view('pesanan.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = \App\Models\Menu::all();
        return view('pesanan.create', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number'  => 'required|integer',
            'menu_id'       => 'required|array|min:1',
            'menu_id.*'     => 'required|exists:menus,id',
            'quantity'      => 'required|array|min:1',
            'quantity.*'    => 'required|integer|min:1',
        ]);

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => 0,
        ]);

        $totalPrice = 0;
        foreach ($request->menu_id as $index => $menuId) {
            $menu = \App\Models\Menu::find($menuId);
            $quantity = $request->quantity[$index];
            $subtotal = $menu->price * $quantity;

            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'menu_id'  => $menuId,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            $totalPrice += $subtotal;
        }

        $order->update(['total_price' => $totalPrice]);

        return redirect()->route('orders.index')
                         ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::findOrFail($id);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::findOrFail($id);
        return view('orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number'  => 'required|integer',
            'total_price'   => 'required|numeric',
        ]);

        $order = Order::findOrFail($id);
        $order->update($request->all());

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil dihapus.');
    }
}
