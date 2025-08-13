@extends('layouts.app')

@section('title', 'Products List')

@section('content')
<h1 class="mb-4">Products</h1>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Description</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Created At</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($products as $product)
    <tr>
      <td>{{ $product->id }}</td>
      <td>{{ $product->name }}</td>
      <td>{{ $product->description }}</td>
      <td>{{ $product->price }}</td>
      <td>{{ $product->stock }}</td>
      <td>{{$product->created_at}}</td>
      <td>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">Edit</a>

        <a href="{{ route('products.show', $product) }}" class="btn btn-warning btn-sm">Show</a>

        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="6" class="text-center">No products found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endsection