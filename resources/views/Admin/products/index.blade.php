@extends('admin.layouts.app')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Products List</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th width="50">ID</th>
                <th width="80">Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th width="100">Price</th>
                <th width="100">Stock</th>
                <th width="100">Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @php
                            $image = $product->images->first();
                        @endphp
                        @if($image)
                            <img src="/{{ $image->file_path }}" width="60" height="60" style="object-fit:cover;">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>

                    <td>
                        <strong>{{ $product->name }}</strong><br>
                        <small class="text-muted">{{ $product->slug }}</small>
                    </td>

                    <td>
                        {{ $product->category->name ?? '-' }}
                    </td>

                    <td>
                        ₹{{ number_format($product->price, 2) }}  
                        @if($product->sale_price)
                            <br>
                            <small class="text-danger">Sale: ₹{{ number_format($product->sale_price, 2) }}</small>
                        @endif
                    </td>

                    <td>
                        @if($product->stock > 0)
                            <span class="badge bg-success">{{ $product->stock }}</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </td>

                    <td>
                        @if($product->status == 1)
                            <span class="badge bg-primary">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}" 
                              method="POST" 
                              style="display:inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this product?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        No products found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
