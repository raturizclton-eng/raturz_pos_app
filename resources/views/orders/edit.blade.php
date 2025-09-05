@extends('layouts.app')

@section('content')
<div class="container bg-white p-4 rounded">
    <h1 class="text-primary">Edit Pesanan</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pesanan.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="customer_name" class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="table_number" class="form-label">Nomor Meja</label>
            <input type="number" class="form-control" id="table_number" name="table_number" value="{{ old('table_number', $order->table_number) }}" required>
        </div>

        <h5>Menu yang Dipesan</h5>
        <div id="order-items">
        @if(isset($menus) && $order->orderItems)
            @foreach($order->orderItems as $item)
            <div class="row mb-2 order-item">
                <div class="col-md-6">
                    <select name="menu_id[]" class="form-select" required>
                        <option value="">Pilih Menu</option>
                        @if(isset($menus) && count($menus) > 0)
                            @foreach($menus as $menu)
                            <option value="{{ $menu->id }}" {{ $item->menu_id == $menu->id ? 'selected' : '' }}>{{ $menu->name }}</option>
                            @endforeach
                        @else
                            <option value="">No menus available</option>
                        @endif
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="quantity[]" class="form-control" value="{{ $item->quantity }}" min="1" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger btn-remove-item">Hapus</button>
                </div>
            </div>
            @endforeach
        @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Pesanan</button>
    </form>
</div>

@if(session('receipt'))
<div class="mt-4 p-3 bg-white border rounded">
    <h3 class="text-primary">Struk Pesanan</h3>
    <p><strong>Nama Pelanggan:</strong> {{ session('receipt')['customer_name'] }}</p>
    <p><strong>Nomor Meja:</strong> {{ session('receipt')['table_number'] }}</p>
    <h5>Menu:</h5>
    <ul class="list-group">
        @foreach(session('receipt')['items'] as $item)
        <li class="list-group-item">{{ $item['name'] }} x {{ $item['quantity'] }}</li>
        @endforeach
    </ul>
    <p><strong>Total Harga:</strong> Rp {{ number_format(session('receipt')['total_price'], 3, ',', '.') }}</p>
</div>
@endif
@endsection
