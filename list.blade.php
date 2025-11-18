@extends('layouts.app')

@section('title', 'Products')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Products</h2>
    <a href="{{ route('products.create') }}" class="btn btn-danger">Add new product</a>
  </div>

  <div class="row row-cols-1 row-cols-md-3 g-3">
    @foreach ($products as $product)
      <div class="col">
        <x-product-card :product="$product" />
      </div>
    @endforeach
  </div>

  <div class="mt-4">
    {{ $products->links() }} <!-- pagination -->
  </div>
@endsection
