@extends('layouts.main')

@section('title', 'Menu Edit')

@section('content')
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <!-- Card Edit Menu -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h1 class="h4 mb-4 text-center">Edit Menu</h1>

            <form action="{{ route('menus.update', $menu->id) }}" method="POST">
              @csrf
              @method('PUT')

              <!-- Nama -->
              <div class="mb-3">
                <label for="name" class="form-label">Nama Menu</label>
                <input 
                  type="text" 
                  id="name" 
                  name="name" 
                  class="form-control" 
                  value="{{ old('name', $menu->name) }}" 
                  required
                >
              </div>

              <!-- Harga -->
              <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input 
                  type="number" 
                  id="price" 
                  name="price" 
                  class="form-control" 
                  value="{{ old('price', $menu->price) }}" 
                  required
                >
              </div>

              <!-- Kategori -->
              <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select id="category_id" name="category_id" class="form-select" required>
                  @foreach($categories as $category)
                    <option 
                      value="{{ $category->id }}" 
                      {{ $menu->category_id == $category->id ? 'selected' : '' }}
                    >
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <!-- Tombol -->
              <div class="d-flex justify-content-between">
                <a href="{{ route('menus.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
@endsection
