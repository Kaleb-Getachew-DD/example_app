@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="card shadow-sm border-0">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">{{ $product->name }}</h5>
  </div>
  <div class="card-body">
    <p class="mb-2"><strong>Description:</strong></p>
    <p>{{ $product->description ?? 'No description provided.' }}</p>

    <p class="mb-2"><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
    <p class="mb-2"><strong>Stock:</strong> {{ $product->stock }}</p>

    <p class="text-muted"><small>Created at: {{ $product->created_at->format('Y-m-d H:i') }}</small></p>
  </div>
  <div class="card-footer bg-light">
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
      @csrf
      @method('DELETE')
      <button class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
    </form>
  </div>
</div>
@endsection