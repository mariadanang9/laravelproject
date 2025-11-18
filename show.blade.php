@extends('layouts.app')

@section('title', $product->name)

@section('content')
  <div class="card">
    <div class="card-body">
      <h3>{{ $product->name }}</h3>
      <p>{{ $product->description }}</p>
      <p class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
      <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">Edit</a>
      <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
  </div>
@endsection
