@extends('layouts.main')

@section('title', 'Pesanan')

@section('content')
<div class="container py-5">
  <h1 class="mb-4 text-center">Daftar Order</h1>

  <!-- Form Tambah Order -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5 class="card-title mb-3">Tambah Order</h5>
      <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
        @csrf
        <div class="row g-3 align-items-end">
          
          <!-- Pilih Menu -->
          <div class="col-md-4">
            <label for="menu_id" class="form-label">Menu</label>
            <select name="menu_id" id="menu_id" class="form-select" required>
              <option value="" disabled selected>Pilih menu</option>
              @foreach($menus as $menu)
                <option value="{{ $menu->id }}" data-price="{{ $menu->price }}">
                  {{ $menu->name }} - Rp {{ number_format($menu->price,0,',','.') }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Jumlah -->
          <div class="col-md-3">
            <label for="quantity" class="form-label">Jumlah</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1" required>
          </div>

          <!-- Tombol -->
          <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tambah</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Daftar Order -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title mb-3">Daftar Order</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Total Amount</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              <tr>
                <td>{{ $order->id }}</td>
                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                <td><form action="{{ route('orders.show', $order->id) }}" method="get">
                  <button type="submit" class="btn btn-primary">Detail</button>  
                </form></td>
              </tr>
            @empty
              <tr>
                <td colspan="2" class="text-center">Belum ada order</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
