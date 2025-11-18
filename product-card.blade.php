<div class="card h-100">
  <div class="card-body d-flex flex-column">
    <h5 class="card-title">{{ $product->name }}</h5>
    <p class="card-text text-muted mb-2">{{ Str::limit($product->description, 80) }}</p>
    <div class="mt-auto">
      <p class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
      <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-primary">View</a>
      <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
    </div>
  </div>
</div>
