@extends('layouts.main')

@section('title', 'Kategori Edit')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <!-- Card Edit Category -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h1 class="h4 mb-4 text-center">Edit Category</h1>

            <form action="{{ route('categories.update', $category->id) }}" method="POST">
              @csrf
              @method('PUT')

              <!-- Input Nama -->
              <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori</label>
                <input 
                  type="text" 
                  id="name" 
                  name="name" 
                  class="form-control" 
                  value="{{ old('name', $category->name) }}" 
                  required
                >
              </div>

              <!-- Tombol -->
              <div class="d-flex justify-content-between">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
              </div>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
@endsection