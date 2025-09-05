@extends('layouts.app')

@section('content')
<div class="container bg-white p-4 rounded">
    <h1 class="text-primary">Edit Pesanan</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pesanan.update', $order->id) }}" method="POST" id="edit-order-form">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="customer_name" class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" 
                   value="{{ old('customer_name', $order->customer_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="table_number" class="form-label">Nomor Meja</label>
            <input type="number" class="form-control" id="table_number" name="table_number" 
                   value="{{ old('table_number', $order->table_number) }}" required>
        </div>

        <h5>Menu yang Dipesan</h5>
        <div id="order-items">
            @foreach($order->orderItems as $index => $item)
            <div class="row mb-2 order-item">
                <div class="col-md-6">
                    <select name="menu_id[]" class="form-select" required>
                        <option value="">Pilih Menu</option>
                        @foreach($menus as $menu)
                        <option value="{{ $menu->id }}" 
                            {{ $menu->id == old('menu_id.'.$index, $item->menu_id) ? 'selected' : '' }}>
                            {{ $menu->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="quantity[]" class="form-control" 
                           value="{{ old('quantity.'.$index, $item->quantity) }}" min="1" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger btn-remove-item">Hapus</button>
                </div>
            </div>
            @endforeach
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="add-menu">Tambah Menu</button>
        <br>
        <button type="submit" class="btn btn-primary">Update Pesanan</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const orderItems = document.getElementById('order-items');
        const addMenuBtn = document.getElementById('add-menu');

        addMenuBtn.addEventListener('click', function () {
            const newItem = document.querySelector('.order-item').cloneNode(true);
            newItem.querySelector('select').value = '';
            newItem.querySelector('input').value = 1;
            orderItems.appendChild(newItem);
            attachRemoveEvent(newItem);
        });

        function attachRemoveEvent(item) {
            const removeBtn = item.querySelector('.btn-remove-item');
            removeBtn.addEventListener('click', function () {
                if (orderItems.children.length > 1) {
                    item.remove();
                } else {
                    alert('Minimal harus ada satu menu yang dipesan.');
                }
            });
        }

        document.querySelectorAll('.order-item').forEach(item => attachRemoveEvent(item));
    });
</script>
@endsection