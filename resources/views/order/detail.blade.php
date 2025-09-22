@extends('layouts.main')

@section('title', 'Order Detail')

@section('content')
<div class="container">
    <h1>Detail Order #{{ $order->id }}</h1>

    <div class="mb-3">
        <strong>Total Amount: </strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}
    </div>

    <h3>Daftar Item</h3>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
                <tr>
                    <td>{{ $item->menu->name }}</td>
                    <td>{{ $item->menu->category->name }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection