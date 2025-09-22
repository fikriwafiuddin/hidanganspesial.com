<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="d-flex justify-content-start align-items-center">

      <div class="container py-5">
    <h2 class="text-center mb-4">Navigasi Aplikasi</h2>
    <div class="row g-4">

      <!-- Card Menu -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
          <h5 class="card-title">Menu</h5>
            <p class="card-text">Lihat daftar menu makanan dan minuman.</p>
            <a href="{{ route('menus.index') }}" class="btn btn-primary">Pergi ke Menu</a>
          </div>
        </div>
      </div>

      <!-- Card Kategori -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Kategori</h5>
            <p class="card-text">Jelajahi menu berdasarkan kategori.</p>
            <a href="{{ route('categories.index') }}" class="btn btn-success">Pergi ke Kategori</a>
          </div>
        </div>
      </div>

      <!-- Card Pesanan -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Pesanan</h5>
            <p class="card-text">Lihat dan kelola pesanan Anda.</p>
            <a href="{{ route('orders.index') }}" class="btn btn-warning">Pergi ke Pesanan</a>
          </div>
        </div>
      </div>

    </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>