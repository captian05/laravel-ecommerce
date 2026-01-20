@extends('layouts.app')

@section('content')
<h3>Edit Product</h3>

<form method="POST" action="{{ route('admin.products.update', $product->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-2">
        <label>Name</label>
        <input name="name" class="form-control" value="{{ $product->name }}">
    </div>

    <div class="mb-2">
        <label>Price</label>
        <input type="number" name="price" class="form-control" value="{{ $product->price }}">
    </div>

    <div class="mb-2">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="{{ $product->stock }}">
    </div>

    <button class="btn btn-success">Update</button>
</form>
@endsection
