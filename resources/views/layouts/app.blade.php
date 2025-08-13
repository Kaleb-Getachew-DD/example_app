<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .sidebar {
      width: 240px;
      background-color: #1e293b;
      color: white;
      flex-shrink: 0;
    }

    .sidebar a {
      color: #cbd5e1;
      text-decoration: none;
      display: block;
      padding: 10px 15px;
    }

    .sidebar a:hover {
      background-color: #334155;
      color: #fff;
    }

    .header {
      background-color: #0f172a;
      color: white;
      padding: 10px 20px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .main-content {
      flex-grow: 1;
      padding: 20px;
      background-color: #f1f5f9;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header class="header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">My Example Laravel App</h5>
    <div>
      <span class="me-3">Hello, User</span>
      
    </div>
  </header>

  <div class="d-flex flex-grow-1" style="min-height: calc(100vh - 56px);">
    <!-- Sidebar -->
    <nav class="sidebar">
      <h6 class="p-3 border-bottom border-secondary">Menu</h6>
      <a href="{{ route('products.index') }}">📦 Products</a>
      <a href="{{route('products.create')}}">👤 Create Product</a>
    </nav>

    <!-- Main Content -->
    <main class="main-content w-100">
      @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @yield('content')
    </main>
  </div>

</body>

</html>