@extends('layouts.app')

@section('title', isset($product) ? 'Edit Product' : 'Create Product')

@section('content')
  <div class="card">
    <div class="card-body">
      <h3>{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h3>

      <form method="POST" action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required value="{{ old('name', $product->name ?? '') }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Price (Rp)</label>
          <input type="number" name="price" class="form-control" required value="{{ old('price', $product->price ?? 0) }}">
        </div>

        <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Update' : 'Save' }}</button>
      </form>
    </div>
  </div>
@endsection
