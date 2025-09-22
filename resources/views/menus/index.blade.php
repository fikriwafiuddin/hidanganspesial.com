@extends('layouts.main')

@section('title', "Menu")

@section('content')
  <div class="container py-5">
    <!-- Judul -->
    <h1 class="mb-4 text-center">Daftar Menu</h1>

    <!-- Form Tambah Menu -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Tambah Menu</h5>
        <form action="{{ route('menus.store') }}" method="POST" class="row g-3">
          @csrf

          <!-- Nama -->
          <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nama menu" required>
          </div>

          <!-- Harga -->
          <div class="col-md-3">
            <input type="number" name="price" class="form-control" placeholder="Harga" required>
          </div>

          <!-- Kategori -->
          <div class="col-md-3">
            <select name="category_id" class="form-select" required>
              <option value="" disabled selected>Pilih kategori</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
              @endforeach
            </select>
          </div>

          <!-- Tombol -->
          <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tambah</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Menu -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Daftar Menu</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Nama</th>
                <th scope="col">Harga</th>
                <th scope="col">Kategori</th>
                <th scope="col" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($menus as $menu)
              <tr>
                <td>{{ $menu->id }}</td>
                <td>{{ $menu->name }}</td>
                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td>{{ $menu->category->name }}</td>
                <td class="text-center">
                  <div class="d-flex justify-content-center gap-2">
                    <form action="{{ route('menus.edit', $menu->id) }}" method="GET" class="d-inline">
                      <button class="btn btn-sm btn-warning">Update</button>
                    </form>
                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center">Belum ada menu</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection
