@extends('layouts.app')

@section('content')
<h3>Add Product</h3>

<form method="POST" action="{{ route('admin.products.store') }}">
    @csrf

    <div class="mb-2">
        <label>Name</label>
        <input name="name" class="form-control">
    </div>

    <div class="mb-2">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-2">
        <label>Price</label>
        <input type="number" name="price" class="form-control">
    </div>

    <div class="mb-2">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection
