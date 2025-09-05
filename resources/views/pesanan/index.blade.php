@extends('layouts.app')

@section('content')
<div class="container bg-white p-4 rounded">
    <h1 class="text-primary">Daftar Pesanan</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->isEmpty())
        <p>Tidak ada pesanan.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor Meja</th>
                    <th>Total Harga</th>
                    <th>Struk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->table_number }}</td>
                    <td>Rp {{ number_format($order->total_price, 3, ',', '.') }}</td>
                    <td>
                        <button class="btn btn-sm btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#struk-{{ $order->id }}" aria-expanded="false" aria-controls="struk-{{ $order->id }}">
                            Tampilkan Struk
                        </button>
                        <div class="collapse mt-2" id="struk-{{ $order->id }}">
                            <div class="card card-body bg-light text-dark">
                                <p><strong>Nama Pelanggan:</strong> {{ $order->customer_name }}</p>
                                <p><strong>Nomor Meja:</strong> {{ $order->table_number }}</p>
                                <p><strong>Detail Pesanan:</strong></p>
                                <ul>
                                    @if($order->orderItems)
                                        @foreach($order->orderItems as $item)
                                            <li>{{ $item->menu->name }} x {{ $item->quantity }} = Rp {{ number_format($item->subtotal, 3, ',', '.') }}</li>
                                        @endforeach
                                    @else
                                        <li>Tidak ada item pesanan.</li>
                                    @endif
                                </ul>
                                <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_price, 3, ',', '.') }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('pesanan.edit', $order->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pesanan.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
