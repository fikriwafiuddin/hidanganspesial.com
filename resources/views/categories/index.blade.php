@extends('layouts.main')

@section('title', "Kategori")

@section('content')
  <div class="container py-5">
    <!-- Judul -->
    <h1 class="mb-4 text-center">Kategori</h1>

    <!-- Form Tambah Kategori -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Tambah Kategori</h5>
        <form action="{{ route('categories.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-8">
                <input name="name" type="text" class="form-control" placeholder="Nama kategori" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
            </div>
        </form>
      </div>
    </div>

    <!-- Tabel Kategori -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">Daftar Kategori</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Nama</th>
                <th scope="col" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($categories as $category)
                  <tr>
                    <td>{{ $category['id'] }}</td>
                    <td>{{ $category['name'] }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <form action="{{ route('categories.edit', $category->id) }}" method="GET" class="d-inline">
                                <button class="btn btn-sm btn-warning">Update</button>
                            </form>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>

                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection
