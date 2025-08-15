@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Product</h3>

        <a href="{{ route('products.index') }}" class="btn btn-primary my-3">
            <span class="fas fa-arrow-left"></span>
            Kembali
        </a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary my-3">
            <span class="fas fa-edit"></span>
            Edit
        </a>

        <table class="table table-striped">
            <tr>
                <td colspan="2">
                    <img src="{{ asset('storage/images/' . $product->images) }}" width="300">
                </td>
            </tr>
            <tr>
                <th>ID</th>
                <td>{{ $product->id }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $product->name }}</td>
            </tr>
            <tr>
                <th>Price</th>
                <td>{{ $product->price }}</td>
            </tr>

            <tr>
                <th>Stock</th>
                <td>{{ $product->stock }}</td>
            </tr>

            <tr>
                <th>Unit</th>
                <td>{{ $product->unit }}</td>
            </tr>

            <tr>
                <th>Description</th>
                <td>{{ $product->description }}</td>
            </tr>
        </table>
    </div>
@endsection
