@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<h1>Edit Product</h1>

<form action="{{ route('products.update', $product) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
  <div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
  <div class="mb-3">
    <label>Price</label>
    <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $product->price) }}" required>
    @error('price') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
  <div class="mb-3">
    <label>Stock</label>
    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
    @error('stock') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection